<?php

namespace App\Services;

use App\Models\Loan;
use App\Models\LoanInstallment;
use App\Models\Member;
use App\Models\MemberDue;
use App\Models\MemberFine;
use App\Models\MemberPenalty;
use Carbon\CarbonImmutable;

/**
 * Figures for the one-page "MASI 2002 GROUP STATUS" report that is shared with members:
 * group summary, each member's contributions, and every active and overdue loan.
 * Always the position today.
 */
class GroupStatusReport
{
    private const TIMEZONE = 'Africa/Dar_es_Salaam';

    public function __construct(
        private GroupStatusService $groupStatus,
        private ContributionLedger $ledger,
        private LoanOverviewService $loanOverview,
    ) {}

    /** @return array<string, mixed> */
    public function build(): array
    {
        $now = CarbonImmutable::now(self::TIMEZONE);
        $today = $now->toDateString();
        $monthEnd = $now->endOfMonth()->toDateString();
        $year = $now->year;

        $status = $this->groupStatus->build($year);

        return [
            'date' => $now,
            'year' => $year,
            'summary' => [
                'fund' => $status['money']['fund'],
                'cash' => $status['money']['cash'],
                'outside' => $status['money']['outside'],
                'profit' => $status['profit']['earned'],
                'collected' => $status['contributions']['collected'],
                'expected' => $status['contributions']['expected'],
                'percent' => $status['contributions']['percent'],
                'expenses' => $status['expenses']['total'],
            ],
            'members' => $this->members($year, $today, $monthEnd),
            'loans' => $this->loans($today),
        ];
    }

    /** @return array<string, mixed> */
    private function members(int $year, string $today, string $monthEnd): array
    {
        $rows = Member::query()->orderBy('name')->get()->map(function (Member $member) use ($year, $today, $monthEnd) {
            $statement = $this->ledger->statementForMember($member, $year);
            $dues = $member->dues()->with('penalties')->get();

            // Behind = monthly fees whose due date has passed and are not fully paid (any year).
            $pastDue = $dues->filter(fn (MemberDue $d) => $d->due_date->toDateString() < $today && $d->balance() > 0);
            $penalties = (float) $dues->flatMap(fn (MemberDue $d) => $d->penalties)->sum(fn (MemberPenalty $p) => $p->balance());
            $fines = (float) $member->fines()->get()->sum(fn (MemberFine $f) => $f->balance());
            $currentFee = $dues->first(fn (MemberDue $d) => $d->due_date->toDateString() >= $today && $d->due_date->toDateString() <= $monthEnd);

            return [
                'name' => $member->name,
                'paid' => (float) $statement['year_totals']['paid'],
                'behind' => (float) $pastDue->sum(fn (MemberDue $d) => $d->balance()),
                'months_behind' => $pastDue->count(),
                'unpaid_charges' => $penalties + $fines,
                'current_fee' => $currentFee ? (float) $currentFee->amount : 0.0,
            ];
        });

        return [
            'rows' => $rows,
            'paid' => (float) $rows->sum('paid'),
            'behind' => (float) $rows->sum('behind'),
            'unpaid_charges' => (float) $rows->sum('unpaid_charges'),
            'current_fee' => (float) $rows->max('current_fee'),
        ];
    }

    /** @return array<string, mixed> */
    private function loans(string $today): array
    {
        $loans = Loan::query()
            ->with(['member', 'installments', 'penalties'])
            ->where('status', Loan::STATUS_DISBURSED)
            ->get();

        $row = fn (Loan $loan) => [
            'member' => $loan->member->name,
            'amount' => (float) $loan->effectiveAmount(),
            'outstanding' => (float) $loan->outstandingBalance(),
            'repaid' => $this->loanOverview->repaidPercent($loan),
            'last_due' => $loan->periodEndDate(),
            'penalty_only' => $loan->installments->sum(fn (LoanInstallment $i) => $i->balance()) <= 0
                && $loan->penalties->sum(fn ($p) => $p->balance()) > 0,
            'since' => $loan->installments->sortBy('due_date')
                ->first(fn (LoanInstallment $i) => $i->balance() > 0 && $i->due_date->toDateString() < $today)?->due_date,
        ];

        [$overdue, $active] = $loans->partition(fn (Loan $loan) => $loan->isOverdue($today));

        $overdue = $overdue->map($row)->sortByDesc('outstanding')->values();
        $active = $active->map($row)->sortBy(fn ($r) => $r['last_due']?->toDateString() ?? '9999')->values();

        return [
            'overdue' => $overdue,
            'overdue_total' => (float) $overdue->sum('outstanding'),
            'active' => $active,
            'active_total' => (float) $active->sum('outstanding'),
        ];
    }
}
