{{-- MASI 2002 GROUP STATUS: one A4 page for members. Built for DomPDF: tables only, no flex/grid. --}}
@php
    $s = $report['summary'];
    $m = $report['members'];
    $l = $report['loans'];
    $n = fn ($v) => number_format((float) $v, 0);
    $behindLabel = fn (int $months) => $months === 0 ? 'Up to date' : $months . ' ' . ($months === 1 ? 'month' : 'months') . ' behind';
@endphp
<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>MASI 2002 GROUP STATUS</title>
    <style>
        @page { size: A4 portrait; margin: 14mm 13mm 16mm 13mm; }
        * { font-family: DejaVu Sans, sans-serif; }
        body { font-size: 8.6pt; color: #1d2433; margin: 0; }
        table { width: 100%; border-collapse: collapse; }
        .head td { padding: 0 0 5px 0; border-bottom: 2px solid #C4512B; vertical-align: bottom; }
        .title { font-size: 15pt; font-weight: bold; color: #0E1430; letter-spacing: .5px; }
        .date { text-align: right; color: #6b7488; font-size: 9pt; }
        .kpi { margin-top: 9px; border-collapse: separate; border-spacing: 4px 0; }
        .kpi td { padding: 6px 8px; background: #F1F3F7; border-radius: 4px; width: 25%; }
        .kpi td.dark { background: #0E1430; color: #fff; }
        .kpi .k { font-size: 7.6pt; color: #6b7488; }
        .kpi td.dark .k { color: #AEB6D3; }
        .kpi .v { font-size: 11.5pt; font-weight: bold; margin-top: 1px; }
        .line { margin-top: 6px; color: #3a4256; }
        .line b { color: #1d2433; }
        h2 { font-size: 10.5pt; color: #0E1430; margin: 12px 0 4px 0; }
        .grid th { background: #0E1430; color: #fff; font-weight: bold; text-align: left; padding: 4px 5px; font-size: 8pt; }
        .grid td { padding: 3.2px 5px; border-bottom: 0.5px solid #e2e5ec; }
        .grid .r { text-align: right; }
        .grid tr.total td { background: #F1F3F7; font-weight: bold; border-bottom: 0; }
        .grid tr.group td { font-weight: bold; padding: 3.5px 5px; border-bottom: 0; }
        .grid tr.group.red td { background: #FBEDEA; color: #A12A1C; }
        .grid tr.group.blue td { background: #EEF1FA; color: #1F3A68; }
        .red { color: #A12A1C; }
        .muted { color: #6b7488; }
        .pill { padding: 0 5px; border-radius: 6px; font-size: 7.6pt; white-space: nowrap; }
        .pill.ok { background: #DDF0E3; color: #1D6B3A; }
        .pill.warn { background: #FCEBC8; color: #8A5A00; }
        .pill.bad { background: #FADCD6; color: #A12A1C; }
        .note { margin-top: 3px; font-size: 7.6pt; color: #6b7488; }
        .footer { position: fixed; bottom: -8mm; left: 0; right: 0; text-align: center; color: #6b7488; font-size: 8pt; letter-spacing: 1px; border-top: 0.5px solid #d9dce3; padding-top: 4px; }
    </style>
</head>
<body>
    <div class="footer">MASI 2002 GROUP</div>

    <table class="head">
        <tr>
            <td class="title">MASI 2002 GROUP STATUS</td>
            <td class="date">{{ $report['date']->format('j F Y') }}</td>
        </tr>
    </table>

    <table class="kpi">
        <tr>
            <td class="dark"><div class="k">Total group fund</div><div class="v">{{ $n($s['fund']) }}</div></td>
            <td><div class="k">Cash available</div><div class="v">{{ $n($s['cash']) }}</div></td>
            <td><div class="k">On loan to members</div><div class="v">{{ $n($s['outside']) }}</div></td>
            <td><div class="k">Loan profit earned</div><div class="v">{{ $n($s['profit']) }}</div></td>
        </tr>
    </table>
    <div class="line">
        Fees collected {{ $report['year'] }}: <b>{{ $n($s['collected']) }}</b> of {{ $n($s['expected']) }} due ({{ $s['percent'] }}%)
        &nbsp;&nbsp;&nbsp; Expenses {{ $report['year'] }}: <b>{{ $n($s['expenses']) }}</b>
    </div>

    <h2>1. Contributions by member</h2>
    <table class="grid">
        <tr>
            <th>Member</th>
            <th class="r">Paid {{ $report['year'] }}</th>
            <th class="r">Behind (past months)</th>
            <th class="r">Unpaid penalties and fines</th>
            <th>Status</th>
        </tr>
        @foreach ($m['rows'] as $row)
            <tr>
                <td>{{ $row['name'] }}</td>
                <td class="r">{{ $n($row['paid']) }}</td>
                <td class="r {{ $row['months_behind'] >= 2 ? 'red' : '' }}">{{ $row['behind'] > 0 ? $n($row['behind']) : '–' }}</td>
                <td class="r {{ $row['unpaid_charges'] >= 100000 ? 'red' : '' }}">{{ $row['unpaid_charges'] > 0 ? $n($row['unpaid_charges']) : '–' }}</td>
                <td><span class="pill {{ $row['months_behind'] === 0 ? 'ok' : ($row['months_behind'] === 1 ? 'warn' : 'bad') }}">{{ $behindLabel($row['months_behind']) }}</span></td>
            </tr>
        @endforeach
        <tr class="total">
            <td>Total</td>
            <td class="r">{{ $n($m['paid']) }}</td>
            <td class="r">{{ $n($m['behind']) }}</td>
            <td class="r">{{ $n($m['unpaid_charges']) }}</td>
            <td></td>
        </tr>
    </table>
    @if ($m['current_fee'] > 0)
        <div class="note">{{ $report['date']->format('F') }} fee ({{ $n($m['current_fee']) }}) is due by {{ $report['date']->endOfMonth()->format('j M') }} and is not counted as behind yet.</div>
    @endif

    <h2>2. Loans</h2>
    <table class="grid">
        <tr>
            <th>Member</th>
            <th class="r">Loan</th>
            <th class="r">Still to pay</th>
            <th class="r">Repaid</th>
            <th>Last due date / status</th>
        </tr>
        @if ($l['overdue']->isNotEmpty())
            <tr class="group red"><td colspan="5">Overdue ({{ $l['overdue']->count() }}) &middot; {{ $n($l['overdue_total']) }}</td></tr>
            @foreach ($l['overdue'] as $loan)
                <tr>
                    <td>{{ $loan['member'] }}</td>
                    <td class="r">{{ $n($loan['amount']) }}</td>
                    <td class="r red">{{ $n($loan['outstanding']) }}</td>
                    <td class="r">{{ $loan['repaid'] }}%</td>
                    <td class="red">
                        @if ($loan['penalty_only'])Penalty unpaid @elseif ($loan['since'])Overdue since {{ $loan['since']->format('j M Y') }}@else Overdue @endif
                    </td>
                </tr>
            @endforeach
        @endif
        @if ($l['active']->isNotEmpty())
            <tr class="group blue"><td colspan="5">Active, on track ({{ $l['active']->count() }}) &middot; {{ $n($l['active_total']) }}</td></tr>
            @foreach ($l['active'] as $loan)
                <tr>
                    <td>{{ $loan['member'] }}</td>
                    <td class="r">{{ $n($loan['amount']) }}</td>
                    <td class="r">{{ $n($loan['outstanding']) }}</td>
                    <td class="r">{{ $loan['repaid'] }}%</td>
                    <td>{{ $loan['last_due'] ? 'Last due ' . $loan['last_due']->format('j M Y') : '–' }}</td>
                </tr>
            @endforeach
        @endif
        @if ($l['overdue']->isEmpty() && $l['active']->isEmpty())
            <tr><td colspan="5" class="muted">No active or overdue loans.</td></tr>
        @endif
    </table>
</body>
</html>
