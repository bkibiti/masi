@extends("layouts.master")

@section('content-title')
    My Loans
@endsection

@section('content-sub-title')
    <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="bi bi-house"></i></a></li>
    <li class="breadcrumb-item active">My Loans</li>
@endsection

@section("content")
<div class="col-12 d-flex justify-content-end mb-3">
    @if ($hasActiveLoan)
        <button type="button" class="btn btn-primary" disabled title="You already have an active loan">
            <i class="bi bi-cash-coin"></i> Apply for a loan
        </button>
        <span class="text-muted small align-self-center ms-2">You already have an active loan; apply again once it's settled.</span>
    @else
        <a href="{{ route('account.loans.create') }}" class="btn btn-primary"><i class="bi bi-cash-coin"></i> Apply for a loan</a>
    @endif
</div>

@php
    $loanPill = fn ($loan) => match (true) {
        $loan->status === 'disbursed' && $loan->isOverdue(now()->toDateString()) => ['Overdue', 'm-pill-danger'],
        $loan->status === 'disbursed' => ['Active', 'm-pill-primary'],
        $loan->status === 'completed' => ['Completed', 'm-pill-success'],
        $loan->status === 'approved' => ['Approved', 'm-pill-info'],
        in_array($loan->status, ['rejected', 'cancelled'], true) => [ucfirst($loan->status), 'm-pill-muted'],
        default => [ucfirst(str_replace('_', ' ', $loan->status)), 'm-pill-warning'],
    };
@endphp
<div class="col-12">
    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive d-none d-lg-block">
                <table class="table table-hover align-middle mb-0">
                    <thead><tr><th>Loan type</th><th class="text-end">Amount</th><th>Released</th><th>Status</th><th class="text-end">Outstanding</th><th></th></tr></thead>
                    <tbody>
                        @forelse ($loans as $loan)
                            @php [$label, $pill] = $loanPill($loan); @endphp
                            <tr>
                                <td class="fw-semibold">{{ $loan->loanType->name }}</td>
                                <td class="text-end">{{ formatAmount($loan->effectiveAmount()) }}</td>
                                <td>{{ $loan->disbursed_on?->format('j M Y') ?? '—' }}</td>
                                <td><span class="m-pill {{ $pill }}">{{ $label }}</span></td>
                                <td class="text-end {{ $loan->outstandingBalance() > 0 ? 'fw-semibold' : 'text-body-secondary' }}">{{ $loan->outstandingBalance() > 0 ? formatAmount($loan->outstandingBalance()) : '—' }}</td>
                                <td class="text-end"><a href="{{ route('account.loans.show', $loan) }}" class="btn btn-outline-primary btn-sm">View</a></td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-muted p-3">You have no loans yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <ul class="m-list d-lg-none">
                @forelse ($loans as $loan)
                    @php [$label, $pill] = $loanPill($loan); @endphp
                    <li>
                        <a href="{{ route('account.loans.show', $loan) }}" class="m-item">
                            <div class="m-item-main">
                                <div class="d-flex align-items-center gap-2 flex-wrap">
                                    <span class="m-item-title">{{ $loan->loanType->name }}</span>
                                    <span class="m-pill {{ $pill }}">{{ $label }}</span>
                                </div>
                                <div class="m-item-sub">{{ formatAmount($loan->effectiveAmount()) }}@if ($loan->disbursed_on) · released {{ $loan->disbursed_on->format('j M Y') }}@endif</div>
                            </div>
                            <div class="m-item-side d-flex align-items-center gap-2">
                                @if ($loan->outstandingBalance() > 0)
                                    <div><div class="m-item-amount">{{ formatAmount($loan->outstandingBalance()) }}</div><div class="m-item-sub">left</div></div>
                                @endif
                                <i class="bi bi-chevron-right text-body-secondary"></i>
                            </div>
                        </a>
                    </li>
                @empty
                    <li class="m-empty">You have no loans yet.</li>
                @endforelse
            </ul>
        </div>
    </div>
</div>
@endsection

@push("page_scripts")
    @include('partials.notification')
@endpush
