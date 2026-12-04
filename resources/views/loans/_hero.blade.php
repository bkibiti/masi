{{-- Loan summary card, shared by the admin and member loan pages.
     Expects $loan; optional $canCorrectDate (bool), $memberLink (url) --}}
@php
    $today = now()->toDateString();
    $overdue = $loan->isOverdue($today);
    [$heroLabel, $heroPill] = match (true) {
        $overdue => ['Overdue', 'm-pill-danger'],
        $loan->status === 'pending_guarantors' => ['Waiting for guarantors', 'm-pill-warning'],
        $loan->status === 'pending_approval' => ['Waiting for approval', 'm-pill-warning'],
        $loan->status === 'approved' => ['Approved · not released', 'm-pill-info'],
        $loan->status === 'disbursed' => ['Active', 'm-pill-primary'],
        $loan->status === 'completed' => ['Completed', 'm-pill-success'],
        default => [ucfirst(str_replace('_', ' ', $loan->status)), 'm-pill-muted'],
    };
    $released = in_array($loan->status, ['disbursed', 'completed'], true) && $loan->installments->isNotEmpty();
    $totalPayable = $loan->totalPayable();
    $outstanding = $loan->outstandingBalance();
    $repaid = (float) $loan->installments->sum('amount_paid') + (float) $loan->penalties->sum('amount_paid');
    $pct = $totalPayable > 0 ? min(100, (int) floor($repaid / $totalPayable * 100)) : 0;
    $nextInstallment = $loan->installments->sortBy('due_date')->first(fn ($i) => $i->balance() > 0);
    $overdueNow = (float) $loan->installments->filter(fn ($i) => $i->balance() > 0 && $i->due_date->toDateString() < $today)->sum(fn ($i) => $i->balance())
        + (float) $loan->penalties->sum(fn ($p) => $p->balance());
    $interestTotal = (float) $loan->installments->sum('interest');
    $penaltyTotal = (float) $loan->penalties->sum('amount');
    $paidCount = $loan->installments->filter(fn ($i) => $i->isFullyPaid())->count();
@endphp

<div class="col-12 mb-3">
    <div class="ld-hero">
        <div class="ld-hero-top">
            <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                <span class="m-pill {{ $heroPill }}">{{ $heroLabel }}</span>
                <span class="ld-hero-muted small">{{ $loan->loanType?->name }} · {{ $loan->interest_method === 'fixed' ? 'fixed' : 'reducing balance' }} {{ formatAmount($loan->interest_rate) }}%</span>
            </div>
            @if ($released)
                <div class="ld-hero-muted ld-label">{{ $outstanding > 0 ? 'Still to pay' : 'Fully repaid · total paid' }}</div>
                <div class="ld-big {{ $outstanding > 0 && $overdue ? 'ld-big-danger' : '' }}">TZS {{ formatAmount($outstanding > 0 ? $outstanding : $repaid) }}</div>
                <div class="progress ld-progress my-2"><div class="progress-bar" style="width: {{ $pct }}%; background: {{ $pct >= 100 ? '#4CAF6A' : '#E8794E' }}"></div></div>
                <div class="d-flex flex-wrap justify-content-between gap-1 small ld-hero-muted">
                    <span>Repaid <b class="text-white">{{ formatAmount($repaid) }}</b> of {{ formatAmount($totalPayable) }} ({{ $pct }}%)</span>
                    <span>{{ $paidCount }} of {{ $loan->installments->count() }} installments paid</span>
                </div>
                @if ($overdueNow > 0)
                    <div class="ld-alert mt-3"><i class="bi bi-exclamation-circle"></i> <b>{{ formatAmount($overdueNow) }}</b> overdue now @if ($nextInstallment && $nextInstallment->due_date->toDateString() < $today)· since {{ $nextInstallment->due_date->format('j M Y') }}@endif</div>
                @elseif ($nextInstallment)
                    <div class="ld-next mt-3"><i class="bi bi-calendar-event"></i> Next payment <b>{{ formatAmount($nextInstallment->balance()) }}</b> on {{ $nextInstallment->due_date->format('j M Y') }}</div>
                @endif
            @else
                <div class="ld-hero-muted ld-label">{{ $loan->approved_amount !== null ? 'Approved amount' : 'Requested amount' }}</div>
                <div class="ld-big">TZS {{ formatAmount($loan->effectiveAmount()) }}</div>
                <div class="small ld-hero-muted">for {{ $loan->effectiveDurationMonths() }} months</div>
            @endif
        </div>
        <div class="ld-facts">
            <div>
                <span>Loan amount</span>
                <b>{{ formatAmount($loan->effectiveAmount()) }}</b>
                @if ($loan->approved_amount !== null && (float) $loan->approved_amount !== (float) $loan->requested_amount)
                    <small>Requested {{ formatAmount($loan->requested_amount) }}</small>
                @endif
            </div>
            <div>
                <span>Duration</span>
                <b>{{ $loan->effectiveDurationMonths() }} months</b>
                @if ($loan->approved_duration_months && $loan->approved_duration_months != $loan->requested_duration_months)
                    <small>Requested {{ $loan->requested_duration_months }}</small>
                @endif
            </div>
            <div>
                <span>Released on</span>
                <b>{{ $loan->disbursed_on?->format('j M Y') ?? '—' }}</b>
                @if (! empty($canCorrectDate) && in_array($loan->status, ['disbursed', 'completed'], true))
                    <small><a href="#" data-bs-toggle="modal" data-bs-target="#change-release-date">Correct date</a></small>
                @endif
            </div>
            <div>
                <span>Ends</span>
                <b>{{ $loan->periodEndDate()?->format('j M Y') ?? '—' }}</b>
            </div>
            @if ($released)
                <div>
                    <span>Interest</span>
                    <b>{{ formatAmount($interestTotal) }}</b>
                </div>
                <div>
                    <span>Penalties charged</span>
                    <b class="{{ $penaltyTotal > 0 ? 'text-danger' : '' }}">{{ $penaltyTotal > 0 ? formatAmount($penaltyTotal) : 'None' }}</b>
                </div>
            @endif
        </div>
    </div>
</div>
