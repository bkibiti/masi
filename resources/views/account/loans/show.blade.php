@extends("layouts.master")

@php
    $today = now()->toDateString();
    $overdue = $loan->isOverdue($today);
    $statusLabel = match (true) {
        $overdue => 'Overdue',
        $loan->status === 'pending_guarantors' => 'Pending guarantors',
        $loan->status === 'pending_approval' => 'Pending approval',
        $loan->status === 'disbursed' => 'Active',
        default => ucfirst($loan->status),
    };
    $statusBadge = match (true) {
        $overdue => 'text-bg-danger',
        in_array($loan->status, ['pending_guarantors', 'pending_approval']) => 'text-bg-warning',
        $loan->status === 'approved' => 'text-bg-info',
        $loan->status === 'disbursed' => 'text-bg-success',
        $loan->status === 'completed' => 'text-bg-secondary',
        default => 'text-bg-danger',
    };
@endphp

@section('content-title')
    Loan #{{ $loan->id }}
@endsection

@section('content-sub-title')
    <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="bi bi-house"></i></a></li>
    <li class="breadcrumb-item"><a href="{{ route('account.loans.index') }}">My Loans</a></li>
    <li class="breadcrumb-item active">#{{ $loan->id }}</li>
@endsection

@section("content")
@include('loans._hero', ['loan' => $loan])

@if (in_array($loan->status, ['pending_guarantors', 'pending_approval']))
    <div class="col-12 mb-3">
        <div class="ld-actions">
            <form method="POST" action="{{ route('account.loans.cancel', $loan) }}" onsubmit="return confirm('Cancel this loan application?');">
                @csrf
                <button type="submit" class="btn btn-outline-secondary btn-sm">Cancel application</button>
            </form>
        </div>
    </div>
@endif

@if ($loan->purpose)
    <div class="col-12 mb-3"><div class="card"><div class="card-body"><strong>Purpose:</strong> {{ $loan->purpose }}</div></div></div>
@endif

@if ($loan->requiresGuarantors() || $loan->guarantors->isNotEmpty())
    <div class="col-12 mb-3">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Guarantors</h3>
                <div class="text-muted small ms-auto ps-3">
                    Required: TZS {{ formatAmount($loan->required_guarantee_amount) }}.
                    Accepted so far: TZS {{ formatAmount($loan->acceptedGuaranteeAmount()) }}.
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive d-none d-lg-block">
                    <table class="table table-sm mb-0">
                        <thead><tr><th>Guarantor</th><th class="text-end">Amount</th><th>Status</th><th>Responded</th></tr></thead>
                        <tbody>
                            @forelse ($loan->guarantors as $guarantor)
                                <tr>
                                    <td>{{ $guarantor->guarantorMember->name }}</td>
                                    <td class="text-end">{{ formatAmount($guarantor->guaranteed_amount) }}</td>
                                    <td>
                                        <span class="badge {{ match($guarantor->status) { 'accepted' => 'text-bg-success', 'declined' => 'text-bg-danger', default => 'text-bg-warning' } }}">
                                            {{ ucfirst($guarantor->status) }}
                                        </span>
                                    </td>
                                    <td>{{ $guarantor->responded_at?->format('j M Y') }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-muted p-3">No guarantors yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <ul class="m-list d-lg-none">
                    @forelse ($loan->guarantors as $guarantor)
                        <li class="m-item">
                            <div class="m-item-main">
                                <div class="m-item-title">{{ $guarantor->guarantorMember->name }}</div>
                                <div class="m-item-sub">@if ($guarantor->responded_at)Responded {{ $guarantor->responded_at->format('j M Y') }}@else Waiting for reply @endif</div>
                                
                            </div>
                            <div class="m-item-side">
                                <div class="m-item-amount">{{ formatAmount($guarantor->guaranteed_amount) }}</div>
                                <span class="m-pill {{ match($guarantor->status) { 'accepted' => 'm-pill-success', 'declined' => 'm-pill-danger', default => 'm-pill-warning' } }}">{{ ucfirst($guarantor->status) }}</span>
                            </div>
                        </li>
                    @empty
                        <li class="m-empty">No guarantors yet.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
@endif

@include('loans._detail_tabs', ['loan' => $loan, 'showRecorder' => false, 'showTimeline' => false])
@endsection

@push("page_scripts")
    @include('partials.notification')
@endpush
