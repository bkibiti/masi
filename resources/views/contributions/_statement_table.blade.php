{{-- Monthly statement. Expects $statement (ContributionLedger::statementForMember()).
     Desktop: table. Phone: one row per month. --}}
@php
    $pillClass = fn ($status) => match (true) {
        str_starts_with($status, 'Paid on time') => 'm-pill-success',
        str_starts_with($status, 'Paid late') => 'm-pill-warning',
        str_starts_with($status, 'Partly paid') => 'm-pill-info',
        str_starts_with($status, 'Unpaid') => 'm-pill-danger',
        str_starts_with($status, 'Current month') => 'm-pill-primary',
        default => 'm-pill-muted',
    };
    $shortStatus = fn ($status) => \Illuminate\Support\Str::before($status, ' (');
    $paidOn = fn ($row) => $row['last_paid_on'] ? \Carbon\Carbon::parse($row['last_paid_on'])->format('j M Y') : null;
@endphp

<div class="table-responsive d-none d-lg-block">
    <table class="table table-hover align-middle mb-0">
        <thead>
            <tr>
                <th>Month</th>
                <th class="text-end">Expected</th>
                <th class="text-end">Paid</th>
                <th>Paid on</th>
                <th class="text-end">Balance</th>
                <th class="text-end">Penalties</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($statement['months'] as $row)
                <tr>
                    <td class="fw-semibold">{{ $row['label'] }}</td>
                    <td class="text-end">{{ $row['expected'] > 0 ? formatAmount($row['expected']) : '—' }}</td>
                    <td class="text-end">{{ $row['paid'] > 0 ? formatAmount($row['paid']) : '—' }}</td>
                    <td>{{ $paidOn($row) ?? '—' }}</td>
                    <td class="text-end {{ $row['balance'] > 0 ? 'text-danger fw-semibold' : '' }}">{{ $row['balance'] > 0 ? formatAmount($row['balance']) : '—' }}</td>
                    <td class="text-end">{{ $row['penalty_total'] > 0 ? formatAmount($row['penalty_total']) : '—' }}</td>
                    <td><span class="m-pill {{ $pillClass($row['status']) }}" title="{{ $row['status'] }}">{{ $shortStatus($row['status']) }}</span></td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr class="fw-bold">
                <td>Total</td>
                <td class="text-end">{{ formatAmount($statement['year_totals']['expected']) }}</td>
                <td class="text-end">{{ formatAmount($statement['year_totals']['paid']) }}</td>
                <td></td>
                <td class="text-end">{{ formatAmount($statement['year_totals']['balance']) }}</td>
                <td class="text-end">{{ formatAmount($statement['year_totals']['penalties']) }}</td>
                <td></td>
            </tr>
        </tfoot>
    </table>
</div>

<ul class="m-list d-lg-none">
    @foreach ($statement['months'] as $row)
        <li class="m-item">
            <div class="m-item-main">
                <div class="d-flex align-items-center gap-2">
                    <span class="m-item-title">{{ $row['label'] }}</span>
                    <span class="m-pill {{ $pillClass($row['status']) }}">{{ $shortStatus($row['status']) }}</span>
                </div>
                <div class="m-item-sub">
                    @if ($paidOn($row))Paid {{ $paidOn($row) }}@elseif ($row['expected'] > 0)Not paid yet@else Not due @endif
                    @if ($row['penalty_total'] > 0)<span class="text-danger"> · penalty {{ formatAmount($row['penalty_total']) }}</span>@endif
                </div>
            </div>
            <div class="m-item-side">
                <div class="m-item-amount">{{ formatAmount($row['paid']) }}</div>
                @if ($row['expected'] > 0)
                    <div class="m-item-sub">of {{ formatAmount($row['expected']) }}</div>
                @endif
                @if ($row['balance'] > 0)
                    <div class="small text-danger fw-semibold">{{ formatAmount($row['balance']) }} left</div>
                @endif
            </div>
        </li>
    @endforeach
</ul>
<div class="m-total d-lg-none">
    <span>Total {{ $statement['year'] ?? '' }}</span>
    <span>{{ formatAmount($statement['year_totals']['paid']) }} <span class="fw-normal text-body-secondary">of {{ formatAmount($statement['year_totals']['expected']) }}</span></span>
</div>
