@extends("layouts.master")

@section('page_css')
<style>
    .ll-chips { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 8px; padding: 12px; border-bottom: 1px solid #EEF0F4; }
    .ll-chip { display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 1px; min-height: 58px; padding: 6px 2px; border-radius: 12px; background: #F4F5F8; border: 1.5px solid transparent; text-decoration: none; }
    .ll-chip-n { font-size: 1.2rem; font-weight: 800; line-height: 1.1; color: var(--chip); }
    .ll-chip-l { font-size: .72rem; font-weight: 600; color: #5B6477; white-space: nowrap; }
    .ll-chip.is-empty .ll-chip-n { color: #A3AAB8; }
    .ll-chip.active { background: #fff; border-color: var(--chip); box-shadow: 0 1px 4px rgba(14, 20, 48, .08); }
    .ll-chip.active .ll-chip-l { color: #1A2358; }
</style>
@endsection

@section('content-title')
    Loan list
@endsection

@section('content-sub-title')
    <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="bi bi-house"></i></a></li>
    <li class="breadcrumb-item"><a href="{{ route('loans.index') }}">Loans</a></li>
    <li class="breadcrumb-item active">Loan list</li>
@endsection

@section("content")
<div class="col-12 d-flex flex-wrap justify-content-between justify-content-lg-end align-items-center gap-2 mb-3">
    <a href="{{ route('loans.index') }}" class="btn btn-outline-primary btn-sm"><i class="bi bi-bar-chart"></i> Overview</a>
    @can('Manage Loans')
        <a href="{{ route('loans.create') }}" class="btn btn-success btn-sm"><i class="bi bi-plus-lg"></i> New loan<span class="d-none d-sm-inline"> application</span></a>
    @endcan
</div>

<div class="col-12">
    <div class="card">
        <div class="card-header d-none d-lg-block">
            <ul class="nav nav-tabs card-header-tabs" role="tablist">
                @php
                    $tabColors = [
                        'pending_guarantors' => 'warning',
                        'pending_approval' => 'warning',
                        'approved' => 'info',
                        'active' => 'primary',
                        'overdue' => 'danger',
                        'completed' => 'success',
                        'rejected_cancelled' => 'secondary',
                    ];
                @endphp
                @foreach ($tabs as $key => $label)
                    <li class="nav-item">
                        <a class="nav-link d-inline-flex align-items-center {{ $tab === $key ? 'active' : '' }}" href="{{ route('loans.list', array_filter(['tab' => $key, 'member_id' => $memberId, 'loan_type_id' => $loanTypeId])) }}">
                            {{ $label }}
                            <span class="tab-count tab-count-{{ $counts[$key] > 0 ? ($tabColors[$key] ?? 'primary') : 'zero' }}">{{ $counts[$key] }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
        {{-- Phone: every status visible at once, no sideways scrolling --}}
        @php
            $shortLabels = [
                'pending_guarantors' => 'Guarantors',
                'pending_approval' => 'Approval',
                'approved' => 'Approved',
                'active' => 'Active',
                'overdue' => 'Overdue',
                'completed' => 'Completed',
                'rejected_cancelled' => 'Rejected',
            ];
            $chipColors = [
                'pending_guarantors' => '#E08A00', 'pending_approval' => '#E08A00', 'approved' => '#0B7BC1',
                'active' => '#1F3A68', 'overdue' => '#D32F2F', 'completed' => '#2E7D32', 'rejected_cancelled' => '#6C757D',
            ];
        @endphp
        <div class="ll-chips d-lg-none" role="tablist" aria-label="Loan status">
            @foreach ($tabs as $key => $label)
                <a href="{{ route('loans.list', array_filter(['tab' => $key, 'member_id' => $memberId, 'loan_type_id' => $loanTypeId])) }}"
                   class="ll-chip {{ $tab === $key ? 'active' : '' }} {{ $counts[$key] === 0 ? 'is-empty' : '' }}"
                   role="tab" aria-selected="{{ $tab === $key ? 'true' : 'false' }}" title="{{ $label }}"
                   style="--chip: {{ $chipColors[$key] }}">
                    <span class="ll-chip-n">{{ $counts[$key] }}</span>
                    <span class="ll-chip-l">{{ $shortLabels[$key] }}</span>
                </a>
            @endforeach
        </div>
        <div class="card-body p-0">
            <form method="GET" class="row g-2 p-3 pb-2 m-0">
                <input type="hidden" name="tab" value="{{ $tab }}">
                <div class="col-6 col-lg-auto">
                    <select name="member_id" class="form-select" onchange="this.form.submit()">
                        <option value="">All members</option>
                        @foreach ($members as $member)
                            <option value="{{ $member->id }}" @selected((string) $memberId === (string) $member->id)>{{ $member->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-lg-auto">
                    <select name="loan_type_id" class="form-select" onchange="this.form.submit()">
                        <option value="">All loan types</option>
                        @foreach ($loanTypes as $type)
                            <option value="{{ $type->id }}" @selected((string) $loanTypeId === (string) $type->id)>{{ $type->name }}</option>
                        @endforeach
                    </select>
                </div>
            </form>

            <div class="table-responsive d-none d-lg-block">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Member</th>
                            <th>Loan type</th>
                            <th class="text-end">Amount</th>
                            <th class="text-end">Duration</th>
                            <th class="text-end">{{ $tab === 'completed' ? 'Total paid' : 'Total to pay' }}</th>
                            <th style="min-width: 150px">Repaid</th>
                            <th class="text-end">Outstanding</th>
                            <th>Next due</th>
                            <th>Applied</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($rows as $loan)
                            <tr>
                                <td class="fw-semibold">{{ $loan->member->name }}</td>
                                <td>{{ $loan->loanType->name }}</td>
                                <td class="text-end">{{ formatAmount($loan->effectiveAmount()) }}</td>
                                <td class="text-end">{{ $loan->effectiveDurationMonths() }} mo</td>
                                <td class="text-end">{{ $loan->installments->isNotEmpty() ? formatAmount($loan->totalPayable()) : '—' }}</td>
                                <td>
                                    @if ($loan->installments->isNotEmpty())
                                        @php $pct = $overviewService->repaidPercent($loan); @endphp
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="progress flex-grow-1" style="height: 6px"><div class="progress-bar" style="width: {{ $pct }}%; background: #2A3A8C"></div></div>
                                            <span class="small text-body-secondary">{{ $pct }}%</span>
                                        </div>
                                    @else
                                        <span class="text-body-secondary">—</span>
                                    @endif
                                </td>
                                <td class="text-end">{{ formatAmount($loan->outstandingBalance()) }}</td>
                                @php $next = $overviewService->nextDue($loan); @endphp
                                <td class="{{ $next['overdue'] ? 'text-danger fw-semibold' : '' }}" style="white-space: nowrap">{{ $next['text'] }}</td>
                                <td>{{ $loan->applied_at?->format('j M Y') }}</td>
                                <td class="text-end">
                                    <a href="{{ route('loans.show', $loan) }}" class="btn btn-outline-primary btn-sm">View</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="10" class="text-muted p-3">No loans in this tab.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Phone: loan cards --}}
            <ul class="m-list d-lg-none border-top">
                @forelse ($rows as $loan)
                    @php
                        $hasSchedule = $loan->installments->isNotEmpty();
                        $pct = $hasSchedule ? $overviewService->repaidPercent($loan) : 0;
                        $next = $overviewService->nextDue($loan);
                    @endphp
                    <li>
                        <a href="{{ route('loans.show', $loan) }}" class="m-item d-block">
                            <div class="d-flex justify-content-between align-items-start gap-2">
                                <div class="m-item-main">
                                    <div class="m-item-title">{{ $loan->member->name }}</div>
                                    <div class="m-item-sub">{{ $loan->loanType->name }} · {{ formatAmount($loan->effectiveAmount()) }} · {{ $loan->effectiveDurationMonths() }} mo</div>
                                </div>
                                <div class="m-item-side">
                                    @if ($hasSchedule)
                                        @if ($loan->outstandingBalance() > 0)
                                            <div class="m-item-amount">{{ formatAmount($loan->outstandingBalance()) }}</div>
                                            <div class="m-item-sub">left</div>
                                        @else
                                            <span class="m-pill m-pill-success">Fully paid</span>
                                        @endif
                                    @else
                                        <div class="m-item-sub">Applied {{ $loan->applied_at?->format('j M') }}</div>
                                    @endif
                                </div>
                            </div>
                            @if ($hasSchedule)
                                <div class="d-flex align-items-center gap-2 mt-2">
                                    <div class="progress flex-grow-1" style="height: 6px"><div class="progress-bar" style="width: {{ $pct }}%; background: {{ $pct >= 100 ? '#2E7D32' : '#2A3A8C' }}"></div></div>
                                    <span class="small text-body-secondary">{{ $pct }}% of {{ formatAmount($loan->totalPayable()) }}</span>
                                </div>
                            @endif
                            @if ($next['text'] && ! in_array($next['text'], ['—', 'Paid off'], true))
                                <div class="small mt-1 {{ $next['overdue'] ? 'text-danger fw-semibold' : 'text-body-secondary' }}">
                                    <i class="bi {{ $next['overdue'] ? 'bi-exclamation-circle' : 'bi-calendar-event' }}"></i> {{ $next['text'] }}
                                </div>
                            @endif
                        </a>
                    </li>
                @empty
                    <li class="m-empty">No loans in this tab.</li>
                @endforelse
            </ul>
        </div>
    </div>
</div>
@endsection

@push("page_scripts")
    @include('partials.notification')
@endpush
