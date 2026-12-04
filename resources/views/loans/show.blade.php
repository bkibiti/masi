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
    Loan #{{ $loan->id }} — {{ $loan->member->name }}
@endsection

@section('content-sub-title')
    <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="bi bi-house"></i></a></li>
    <li class="breadcrumb-item"><a href="{{ route('loans.list') }}">Loan list</a></li>
    <li class="breadcrumb-item active">#{{ $loan->id }}</li>
@endsection

@section("content")
@include('loans._hero', ['loan' => $loan, 'canCorrectDate' => auth()->user()->can('Disburse Loans')])

<div class="col-12 mb-3">
    <div class="ld-actions">
        @can('Manage Loans')
            @if (in_array($loan->status, ['pending_guarantors', 'pending_approval']))
                <form method="POST" action="{{ route('loans.cancel', $loan) }}" onsubmit="return confirm('Cancel this loan application?');">
                    @csrf
                    <button type="submit" class="btn btn-outline-secondary btn-sm">Cancel application</button>
                </form>
            @endif
        @endcan
        @can('Approve Loans')
            @if ($loan->status === 'pending_approval')
                <button type="button" class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#approve-loan">Approve</button>
                <button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#reject-loan">Reject</button>
            @endif
        @endcan
        @can('Disburse Loans')
            @if ($loan->status === 'approved')
                <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#disburse-loan">Release funds</button>
            @endif
        @endcan
        @can('Record Loan Repayments')
            @if ($loan->status === 'disbursed')
                <button type="button" class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#record-payment">
                    <i class="bi bi-cash-coin"></i> Record repayment
                </button>
            @endif
        @endcan
    </div>
</div>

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
                        <thead><tr><th>Guarantor</th><th class="text-end">Amount</th><th>Status</th><th>Responded</th><th></th></tr></thead>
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
                                    <td>{{ $guarantor->responded_at?->format('j M Y') }} {{ $guarantor->respondedBy?->name ? '('.$guarantor->respondedBy->name.')' : '' }}</td>
                                    <td class="text-end" style="white-space: nowrap">
                                        @can('Manage Loans')
                                            @if ($guarantor->status === 'pending')
                                                <form method="POST" action="{{ route('loans.guarantors.respond', [$loan, $guarantor]) }}" class="d-inline">
                                                    @csrf
                                                    <input type="hidden" name="response" value="accepted">
                                                    <button type="submit" class="btn btn-outline-success btn-sm">Accept</button>
                                                </form>
                                                <form method="POST" action="{{ route('loans.guarantors.respond', [$loan, $guarantor]) }}" class="d-inline">
                                                    @csrf
                                                    <input type="hidden" name="response" value="declined">
                                                    <button type="submit" class="btn btn-outline-danger btn-sm">Decline</button>
                                                </form>
                                            @endif
                                            @if ($loan->status === 'pending_guarantors')
                                                <form method="POST" action="{{ route('loans.guarantors.destroy', [$loan, $guarantor]) }}" class="d-inline" onsubmit="return confirm('Remove this guarantor?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-outline-secondary btn-sm"><i class="bi bi-trash"></i></button>
                                                </form>
                                            @endif
                                        @endcan
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-muted p-3">No guarantors yet.</td></tr>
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
                                @can('Manage Loans')
                                    @if ($guarantor->status === 'pending')
                                        <div class="d-flex gap-2 mt-2">
                                            <form method="POST" action="{{ route('loans.guarantors.respond', [$loan, $guarantor]) }}">@csrf<input type="hidden" name="response" value="accepted"><button type="submit" class="btn btn-outline-success btn-sm">Accept</button></form>
                                            <form method="POST" action="{{ route('loans.guarantors.respond', [$loan, $guarantor]) }}">@csrf<input type="hidden" name="response" value="declined"><button type="submit" class="btn btn-outline-danger btn-sm">Decline</button></form>
                                        </div>
                                    @endif
                                @endcan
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
                @can('Manage Loans')
                    @if ($loan->status === 'pending_guarantors')
                        <form method="POST" action="{{ route('loans.guarantors.store', $loan) }}" class="row g-2 p-3">
                            @csrf
                            <div class="col-md-5">
                                <select name="guarantor_member_id" class="form-select" required>
                                    <option value="">Select guarantor</option>
                                    @foreach ($members as $m)
                                        <option value="{{ $m->id }}">{{ $m->name }} ({{ $m->phone }})</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4">
                                <input type="number" name="guaranteed_amount" class="form-control" placeholder="Guaranteed amount" min="1" step="1" required>
                            </div>
                            <div class="col-md-3">
                                <button type="submit" class="btn btn-outline-primary w-100">Add guarantor</button>
                            </div>
                        </form>
                    @endif
                @endcan
            </div>
        </div>
    </div>
@endif

@include('loans._detail_tabs', ['loan' => $loan, 'showRecorder' => true])

@can('Approve Loans')
    @include('loans._approve_form', ['loan' => $loan])
    @include('loans._reject_form', ['loan' => $loan])
@endcan
@can('Disburse Loans')
    @include('loans._disburse_form', ['loan' => $loan, 'paymentMethods' => $paymentMethods])
    @if (in_array($loan->status, ['disbursed', 'completed']))
        <div class="modal fade" id="change-release-date" tabindex="-1">
            <div class="modal-dialog">
                <form method="POST" action="{{ route('loans.disbursement-date', $loan) }}" class="modal-content">
                    @csrf
                    @method('PUT')
                    <div class="modal-header">
                        <h5 class="modal-title">Correct release date</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <label class="form-label" for="corrected-disbursed-on">Released on <span class="text-danger">*</span></label>
                        <input type="date" id="corrected-disbursed-on" name="disbursed_on" class="form-control" max="{{ now()->toDateString() }}" value="{{ $loan->disbursed_on?->toDateString() }}" required>
                        <div class="form-text">Installment amounts stay the same. Due dates move to run monthly from this date, and penalties and status are recalculated. The application and approval dates move back if they are later.</div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Save date</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
@endcan
@can('Record Loan Repayments')
    @if ($loan->status === 'disbursed')
        @include('contributions.payments._form', ['mode' => 'create', 'members' => [$loan->member]])
    @endif
@endcan
@endsection

@push("page_scripts")
    @include('partials.notification')
@endpush
