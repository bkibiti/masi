{{-- Schedule / Penalties / Payments / Timeline tabs, shared by the admin and member loan pages.
     Expects $loan; optional $showRecorder (bool), $showTimeline (bool, default true). Desktop: tables. Phone: lists. --}}
@php
    $today = now()->toDateString();
    $instStatus = function ($i) use ($today) {
        if ($i->isFullyPaid()) return ['Paid', 'm-pill-success'];
        if ($i->due_date->toDateString() < $today) return [$i->amount_paid > 0 ? 'Overdue · part paid' : 'Overdue', 'm-pill-danger'];
        if ($i->amount_paid > 0) return ['Part paid', 'm-pill-info'];
        if ($i->due_date->format('Y-m') === now()->format('Y-m')) return ['Due this month', 'm-pill-warning'];
        return ['Upcoming', 'm-pill-muted'];
    };
    $statusWord = fn ($s) => $s ? ucfirst(str_replace('_', ' ', $s === 'disbursed' ? 'released' : $s)) : null;
    $counts = [
        'schedule' => $loan->installments->count(),
        'penalties' => $loan->penalties->count(),
        'payments' => $loan->payments->count(),
    ];
@endphp
<div class="col-12">
    <div class="card mb-3 ld-tabs-card">
        <div class="card-header">
            <ul class="nav nav-tabs card-header-tabs" role="tablist">
                <li class="nav-item"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tab-schedule" type="button">Schedule <span class="tab-count tab-count-zero d-none d-lg-inline-flex">{{ $counts['schedule'] }}</span></button></li>
                <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-penalties" type="button">Penalties @if ($counts['penalties'])<span class="tab-count tab-count-danger d-none d-lg-inline-flex">{{ $counts['penalties'] }}</span>@endif</button></li>
                <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-payments" type="button">Payments <span class="tab-count tab-count-zero d-none d-lg-inline-flex">{{ $counts['payments'] }}</span></button></li>
                @if ($showTimeline ?? true)
                <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-timeline" type="button">Timeline</button></li>
                @endif
            </ul>
        </div>
        <div class="card-body p-0">
            <div class="tab-content">
                {{-- Schedule --}}
                <div class="tab-pane fade show active" id="tab-schedule">
                    @if ($loan->installments->isEmpty())
                        <div class="m-empty">No schedule yet. It is created when the loan is released.</div>
                    @else
                        <div class="table-responsive d-none d-lg-block">
                            <table class="table table-hover align-middle mb-0">
                                <thead><tr><th>#</th><th>Due date</th><th class="text-end">Principal</th><th class="text-end">Interest</th><th class="text-end">Installment</th><th class="text-end">Paid</th><th class="text-end">Balance</th><th>Status</th></tr></thead>
                                <tbody>
                                    @foreach ($loan->installments as $installment)
                                        @php [$sLabel, $sClass] = $instStatus($installment); @endphp
                                        <tr>
                                            <td class="text-body-secondary">{{ $installment->number }}</td>
                                            <td class="fw-semibold">{{ $installment->due_date->format('j M Y') }}</td>
                                            <td class="text-end">{{ formatAmount($installment->principal) }}</td>
                                            <td class="text-end">{{ formatAmount($installment->interest) }}</td>
                                            <td class="text-end fw-semibold">{{ formatAmount($installment->amount) }}</td>
                                            <td class="text-end">{{ formatAmount($installment->amount_paid) }}</td>
                                            <td class="text-end {{ $installment->balance() > 0 ? 'fw-semibold' : 'text-body-secondary' }}">{{ $installment->balance() > 0 ? formatAmount($installment->balance()) : '—' }}</td>
                                            <td><span class="m-pill {{ $sClass }}">{{ $sLabel }}</span></td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr class="fw-bold">
                                        <td></td><td>Total</td>
                                        <td class="text-end">{{ formatAmount($loan->installments->sum('principal')) }}</td>
                                        <td class="text-end">{{ formatAmount($loan->installments->sum('interest')) }}</td>
                                        <td class="text-end">{{ formatAmount($loan->installments->sum('amount')) }}</td>
                                        <td class="text-end">{{ formatAmount($loan->installments->sum('amount_paid')) }}</td>
                                        <td class="text-end">{{ formatAmount($loan->installments->sum(fn ($i) => $i->balance())) }}</td>
                                        <td></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                        <ul class="m-list d-lg-none">
                            @foreach ($loan->installments as $installment)
                                @php [$sLabel, $sClass] = $instStatus($installment); @endphp
                                <li class="m-item">
                                    <div class="ld-num {{ $installment->isFullyPaid() ? 'ld-num-done' : '' }}">{{ $installment->isFullyPaid() ? '✓' : $installment->number }}</div>
                                    <div class="m-item-main">
                                        <div class="m-item-title">{{ $installment->due_date->format('j M Y') }}</div>
                                        <div class="m-item-sub">{{ formatAmount($installment->principal) }} + {{ formatAmount($installment->interest) }} interest</div>
                                        @unless ($installment->isFullyPaid())<div class="mt-1"><span class="m-pill {{ $sClass }}">{{ $sLabel }}</span></div>@endunless
                                    </div>
                                    <div class="m-item-side">
                                        <div class="m-item-amount">{{ formatAmount($installment->amount) }}</div>
                                        @if ($installment->isFullyPaid())
                                            <div class="m-item-sub">paid</div>
                                        @elseif ($installment->amount_paid > 0)
                                            <div class="m-item-sub">paid {{ formatAmount($installment->amount_paid) }}</div>
                                            <div class="small fw-semibold {{ $sClass === 'm-pill-danger' ? 'text-danger' : '' }}">{{ formatAmount($installment->balance()) }} left</div>
                                        @endif
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                        <div class="m-total d-lg-none">
                            <span>Total</span>
                            <span>{{ formatAmount($loan->installments->sum('amount')) }} <span class="fw-normal text-body-secondary">· {{ formatAmount($loan->installments->sum(fn ($i) => $i->balance())) }} left</span></span>
                        </div>
                    @endif
                </div>

                {{-- Penalties --}}
                <div class="tab-pane fade" id="tab-penalties">
                    @if ($loan->penalties->isEmpty())
                        <div class="m-empty">No penalties charged on this loan.</div>
                    @else
                        <div class="table-responsive d-none d-lg-block">
                            <table class="table table-hover align-middle mb-0">
                                <thead><tr><th>Charged on</th><th class="text-end">Amount</th><th class="text-end">Paid</th><th class="text-end">Balance</th><th>Status</th></tr></thead>
                                <tbody>
                                    @foreach ($loan->penalties as $penalty)
                                        <tr>
                                            <td class="fw-semibold">{{ $penalty->charged_on->format('j M Y') }}</td>
                                            <td class="text-end">{{ formatAmount($penalty->amount) }}</td>
                                            <td class="text-end">{{ formatAmount($penalty->amount_paid) }}</td>
                                            <td class="text-end {{ $penalty->balance() > 0 ? 'text-danger fw-semibold' : 'text-body-secondary' }}">{{ $penalty->balance() > 0 ? formatAmount($penalty->balance()) : '—' }}</td>
                                            <td><span class="m-pill {{ $penalty->balance() > 0 ? 'm-pill-danger' : 'm-pill-success' }}">{{ $penalty->balance() > 0 ? 'Unpaid' : 'Paid' }}</span></td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <ul class="m-list d-lg-none">
                            @foreach ($loan->penalties as $penalty)
                                <li class="m-item">
                                    <div class="m-item-main">
                                        <div class="m-item-title">Late payment penalty</div>
                                        <div class="m-item-sub">Charged {{ $penalty->charged_on->format('j M Y') }}</div>
                                    </div>
                                    <div class="m-item-side">
                                        <div class="m-item-amount">{{ formatAmount($penalty->amount) }}</div>
                                        @if ($penalty->balance() > 0)
                                            <div class="small text-danger fw-semibold">{{ formatAmount($penalty->balance()) }} unpaid</div>
                                        @else
                                            <span class="m-pill m-pill-success">Paid</span>
                                        @endif
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                        <div class="m-total">
                            <span>Total penalties</span>
                            <span>{{ formatAmount($loan->penalties->sum('amount')) }}@if ($loan->penalties->sum(fn ($p) => $p->balance()) > 0) <span class="text-danger">· {{ formatAmount($loan->penalties->sum(fn ($p) => $p->balance())) }} unpaid</span>@endif</span>
                        </div>
                    @endif
                </div>

                {{-- Payments --}}
                <div class="tab-pane fade" id="tab-payments">
                    @if ($loan->payments->isEmpty())
                        <div class="m-empty">No repayments recorded yet.</div>
                    @else
                        <div class="table-responsive d-none d-lg-block">
                            <table class="table table-hover align-middle mb-0">
                                <thead><tr><th>Paid on</th><th>Method</th><th>Reference</th>@if (! empty($showRecorder))<th>Recorded by</th>@endif<th class="text-end">Amount</th></tr></thead>
                                <tbody>
                                    @foreach ($loan->payments->sortByDesc('paid_on') as $payment)
                                        <tr>
                                            <td class="fw-semibold">{{ $payment->paid_on->format('j M Y') }}</td>
                                            <td>{{ $payment->paymentMethod?->name ?? '—' }}</td>
                                            <td class="text-body-secondary">{{ $payment->reference ?: '—' }}</td>
                                            @if (! empty($showRecorder))<td class="text-body-secondary">{{ $payment->recorder?->name ?? '—' }}</td>@endif
                                            <td class="text-end fw-semibold">{{ formatAmount($payment->amount) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <ul class="m-list d-lg-none">
                            @foreach ($loan->payments->sortByDesc('paid_on') as $payment)
                                <li class="m-item">
                                    <div class="m-item-main">
                                        <div class="m-item-title">{{ $payment->paid_on->format('j M Y') }}</div>
                                        <div class="m-item-sub">{{ $payment->paymentMethod?->name ?? 'Payment' }}@if (! empty($showRecorder) && $payment->recorder) · by {{ $payment->recorder->name }}@endif</div>
                                        @if ($payment->reference)<div class="m-item-sub text-truncate">{{ $payment->reference }}</div>@endif
                                    </div>
                                    <div class="m-item-side"><div class="m-item-amount">{{ formatAmount($payment->amount) }}</div></div>
                                </li>
                            @endforeach
                        </ul>
                        <div class="m-total"><span>Total repaid</span><span>{{ formatAmount($loan->payments->sum('amount')) }}</span></div>
                    @endif
                </div>

                {{-- Timeline --}}
                @if ($showTimeline ?? true)
                <div class="tab-pane fade" id="tab-timeline">
                    <ol class="ld-timeline">
                        @forelse ($loan->statusHistory->sortBy('id') as $event)
                            <li class="{{ $loop->last ? 'is-latest' : '' }}">
                                <div class="ld-tl-title">
                                    @if ($event->from_status){{ $statusWord($event->from_status) }} <i class="bi bi-arrow-right-short"></i>@endif
                                    {{ $statusWord($event->to_status) }}
                                </div>
                                <div class="m-item-sub">
                                    {{ $event->created_at->format('j M Y, H:i') }}
                                    @if (! empty($showRecorder) && $event->changedBy) · by {{ $event->changedBy->name }}@endif
                                </div>
                                @if ($event->note)<div class="ld-tl-note">{{ $event->note }}</div>@endif
                            </li>
                        @empty
                            <li class="m-empty list-unstyled">No history yet.</li>
                        @endforelse
                    </ol>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
