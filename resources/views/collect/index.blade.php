@extends("layouts.master")

@section('page_css')
<style>
    .cl-wrap { max-width: 680px; margin: 0 auto; }
    .cl-card { background: #fff; border-radius: 18px; padding: 14px 16px; border: 1px solid #E8EAF0; }
    .cl-hero { background: #0E1430; color: #fff; border: 0; }
    .cl-hero .cl-muted { color: #C3C9DE; }
    .cl-seg { display: flex; background: #E6E9F0; border-radius: 12px; padding: 3px; }
    .cl-seg a { flex: 1; text-align: center; min-height: 42px; display: flex; align-items: center; justify-content: center; border-radius: 10px; font-weight: 600; color: #556072; text-decoration: none; font-size: .95rem; }
    .cl-seg a.on { background: #fff; color: #172036; font-weight: 700; box-shadow: 0 1px 3px rgba(0,0,0,.08); }
    .cl-chip { border: 1px solid #CDD2DD; background: #fff; color: #172036; border-radius: 999px; min-height: 40px; padding: 0 14px; font-weight: 600; font-size: .9rem; }
    .cl-chip.on { background: #0E1430; border-color: #0E1430; color: #fff; }
    .cl-row { display: flex; align-items: center; gap: 12px; padding: 12px 0; border-bottom: 1px solid #EEF0F4; }
    .cl-row:last-child { border-bottom: 0; }
    .cl-av { width: 42px; height: 42px; border-radius: 50%; background: #E7EAF5; color: #2A3A8C; display: flex; align-items: center; justify-content: center; font-weight: 700; flex: none; }
    .cl-sub { font-size: .85rem; color: #556072; }
    .cl-btn { min-height: 44px; border-radius: 12px; font-weight: 700; padding: 0 16px; border: 0; }
    .cl-btn-p { background: #C4512B; color: #fff; }
    .cl-btn-p:hover { background: #A9431F; color: #fff; }
    .cl-btn-s { background: #EEF1FA; color: #1F3A68; }
    .cl-label { font-size: .8rem; font-weight: 600; color: #556072; margin-bottom: 6px; display: block; }
    .cl-section { font-size: .8rem; font-weight: 700; color: #556072; margin: 4px 4px 6px; }
    /* bottom sheet */
    .offcanvas-bottom.cl-sheet { height: auto; max-height: 92vh; border-radius: 24px 24px 0 0; }
    .cl-sheet .offcanvas-body { padding: 8px 18px calc(18px + env(safe-area-inset-bottom)); display: flex; flex-direction: column; gap: 14px; }
    .cl-grab { width: 40px; height: 5px; border-radius: 999px; background: #D0D4DE; margin: 10px auto 0; }
    .cl-amount { border: 2px solid #2A3A8C; border-radius: 14px; min-height: 60px; font-size: 1.8rem; font-weight: 800; padding: 0 14px; width: 100%; }
    .cl-methods { display: flex; background: #F4F5F8; border-radius: 12px; padding: 3px; }
    .cl-methods label { flex: 1; text-align: center; min-height: 42px; display: flex; align-items: center; justify-content: center; border-radius: 10px; font-weight: 600; color: #556072; cursor: pointer; margin: 0; }
    .cl-methods input { position: absolute; opacity: 0; pointer-events: none; }
    .cl-methods input:checked + label { background: #fff; color: #172036; font-weight: 700; box-shadow: 0 1px 3px rgba(0,0,0,.08); }
    .cl-methods input:focus-visible + label { outline: 2px solid #2A3A8C; }
    .cl-alloc { background: #F4F5F8; border-radius: 12px; padding: 10px 12px; font-size: .88rem; }
    .cl-alloc div { display: flex; justify-content: space-between; gap: 10px; }
    .cl-stat { border-radius: 12px; padding: 9px 6px; text-align: center; background: #F4F5F8; }
    .cl-toast { position: fixed; left: 12px; right: 12px; bottom: calc(92px + env(safe-area-inset-bottom)); max-width: 640px; margin: 0 auto; background: #172036; color: #fff; border-radius: 14px; padding: 10px 14px; display: flex; align-items: center; gap: 12px; z-index: 1080; box-shadow: 0 10px 24px rgba(11,15,36,.3); }
    @media (min-width: 992px) { .cl-toast { bottom: 24px; } }
    .cl-toast button { background: none; border: 0; color: #F08A5D; font-weight: 700; min-height: 44px; }
    .cl-sheet .form-control, .cl-sheet .form-select { min-height: 48px; font-size: 16px; border-radius: 12px; }
</style>
@endsection

@section('content-title')
    Collect
@endsection

@section('content-sub-title')
    <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="bi bi-house"></i></a></li>
    <li class="breadcrumb-item active">Collect</li>
@endsection

@section("content")
@php
    $fmt = fn ($v) => formatAmount($v);
    $initials = fn ($name) => mb_strtoupper(collect(preg_split('/\s+/', trim($name)))->filter()->map(fn ($w) => mb_substr($w, 0, 1))->take(2)->implode(''));
    $monthKey = $month->format('Y-m');
@endphp
<div class="col-12">
<div class="cl-wrap d-flex flex-column gap-3 pb-4">

    <div class="d-flex gap-2 align-items-center">
        <nav class="cl-seg flex-grow-1" aria-label="Collect what">
            <a href="{{ route('collect.index', ['month' => $monthKey]) }}" class="{{ $tab === 'fees' ? 'on' : '' }}">Fees</a>
            <a href="{{ route('collect.index', ['month' => $monthKey, 'tab' => 'loans']) }}" class="{{ $tab === 'loans' ? 'on' : '' }}">Loans</a>
        </nav>
        @if ($tab === 'fees')
            <form method="GET">
                <label for="cl-month" class="visually-hidden">Month</label>
                <select id="cl-month" name="month" class="form-select" style="min-height:44px;border-radius:12px" onchange="this.form.submit()">
                    @foreach ($months as $m)
                        <option value="{{ $m->format('Y-m') }}" @selected($m->format('Y-m') === $monthKey)>{{ $m->format('M Y') }}</option>
                    @endforeach
                </select>
            </form>
        @endif
    </div>

    @if ($tab === 'fees')
        <div class="cl-card cl-hero">
            <div class="d-flex justify-content-between align-items-baseline small"><span class="cl-muted">{{ $month->format('F') }} fees collected</span><b>{{ $progress['paid_count'] }} of {{ $progress['member_count'] }} members</b></div>
            <div class="fs-3 fw-bold my-1">{{ $fmt($progress['collected']) }} <span class="fs-6 fw-normal cl-muted">of {{ $fmt($progress['expected']) }}</span></div>
            <div style="height:8px;background:#1C2550;border-radius:999px;overflow:hidden"><div style="width:{{ $progress['percent'] }}%;height:100%;background:#F08A5D"></div></div>
        </div>

        <div class="d-flex gap-2" role="group" aria-label="Show">
            <button type="button" class="cl-chip on" data-filter="unpaid">Not paid {{ $unpaid->count() }}</button>
            <button type="button" class="cl-chip" data-filter="paid">Paid {{ $paid->count() }}</button>
        </div>

        <div class="cl-card py-0" data-list="unpaid">
            @forelse ($unpaid as $row)
                <div class="cl-row">
                    <span class="cl-av">{{ $initials($row['member']->name) }}</span>
                    <span class="flex-grow-1">
                        <b>{{ $row['member']->name }}</b><br>
                        <span class="cl-sub">Owes {{ $fmt($row['owed']) }}{{ $row['owed'] > $row['month_balance'] ? ' incl. arrears' : '' }}</span>
                    </span>
                    @can('Record Payments')
                        <button type="button" class="cl-btn cl-btn-p" data-record-fee="{{ $row['member']->id }}">Record</button>
                    @endcan
                </div>
            @empty
                <div class="py-4 text-center text-body-secondary">Everyone has paid {{ $month->format('F') }}.</div>
            @endforelse
        </div>

        <div class="cl-card py-0 d-none" data-list="paid">
            @forelse ($paid as $row)
                <div class="cl-row">
                    <span class="cl-av" style="background:#E6F3EA;color:#1D6B3A"><i class="bi bi-check-lg"></i></span>
                    <span class="flex-grow-1"><b>{{ $row['member']->name }}</b><br><span class="cl-sub">{{ $fmt($row['month_paid']) }} paid{{ $row['owed'] > 0 ? ' · still owes '.$fmt($row['owed']) : '' }}</span></span>
                    @can('Record Payments')
                        <button type="button" class="cl-btn cl-btn-s" data-record-fee="{{ $row['member']->id }}">Add</button>
                    @endcan
                </div>
            @empty
                <div class="py-4 text-center text-body-secondary">No one has paid {{ $month->format('F') }} yet.</div>
            @endforelse
        </div>
    @else
        @foreach (['overdue' => 'Overdue', 'due' => 'Due this month'] as $key => $title)
            <div class="cl-section {{ $key === 'overdue' ? 'text-danger' : '' }}">{{ $title }}</div>
            <div class="cl-card py-0">
                @forelse ($loans[$key] as $row)
                    <div class="cl-row">
                        <span class="flex-grow-1">
                            <b>{{ $row['member']->name }}</b><br>
                            <span class="cl-sub">
                                @if ($key === 'overdue')
                                    {{ $row['since'] ? 'since '.$row['since']->format('j M') : 'penalties unpaid' }} · {{ $row['loan']->loanType?->name }} {{ $fmt($row['loan']->effectiveAmount()) }}
                                @else
                                    due {{ $row['next']->due_date->format('j M') }} · installment {{ $row['next']->number }} of {{ $row['loan']->installments->count() }}
                                @endif
                            </span>
                        </span>
                        <span class="text-end">
                            <b class="{{ $key === 'overdue' ? 'text-danger' : '' }}">{{ $fmt($key === 'overdue' ? $row['overdue'] : $row['next']->balance()) }}</b><br>
                            @can('Record Loan Repayments')
                                <button type="button" class="cl-btn {{ $key === 'overdue' ? 'cl-btn-p' : 'cl-btn-s' }} mt-1" style="min-height:38px" data-record-loan="{{ $row['loan']->id }}">Record</button>
                            @endcan
                        </span>
                    </div>
                @empty
                    <div class="py-3 text-center text-body-secondary">{{ $key === 'overdue' ? 'No overdue loans.' : 'Nothing else due this month.' }}</div>
                @endforelse
            </div>
        @endforeach
    @endif
</div>
</div>

{{-- Record sheet (slides up from the bottom) --}}
<div class="offcanvas offcanvas-bottom cl-sheet" tabindex="-1" id="cl-sheet" aria-labelledby="cl-sheet-title">
    <div class="cl-grab" aria-hidden="true"></div>
    <div class="offcanvas-body">
        <form method="POST" action="{{ route('collect.store') }}" id="cl-form" class="d-flex flex-column gap-3" novalidate>
            @csrf
            <input type="hidden" name="member_id" id="cl-member">
            <input type="hidden" name="payment_type_id" id="cl-type">
            <input type="hidden" name="loan_id" id="cl-loan" disabled>
            <input type="hidden" name="amount" id="cl-amount-raw">
            <input type="hidden" name="fee_amount" id="cl-fee-raw" disabled>
            <input type="hidden" name="next_member_id" id="cl-next" disabled>
            <input type="hidden" name="month" value="{{ $monthKey }}">
            <input type="hidden" name="tab" value="{{ $tab }}">

            <div class="d-flex align-items-center gap-3">
                <span class="cl-av" id="cl-initials"></span>
                <span class="flex-grow-1"><b class="fs-5" id="cl-sheet-title"></b><br><span class="cl-sub" id="cl-subtitle"></span></span>
                <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
            </div>

            <div class="row g-2 d-none" id="cl-loan-stats">
                <div class="col-4"><div class="cl-stat" style="background:#FBEDEA"><div class="small text-danger">Overdue</div><b id="cl-s-overdue"></b></div></div>
                <div class="col-4"><div class="cl-stat"><div class="small text-body-secondary">Installment</div><b id="cl-s-inst"></b></div></div>
                <div class="col-4"><div class="cl-stat"><div class="small text-body-secondary">Left in total</div><b id="cl-s-left"></b></div></div>
            </div>

            <div>
                <label class="cl-label" for="cl-amount">Amount (TZS)</label>
                <input type="text" inputmode="numeric" autocomplete="off" class="cl-amount" id="cl-amount" required>
                <div class="d-flex flex-wrap gap-2 mt-2" id="cl-quick"></div>
            </div>

            <div>
                <span class="cl-label">Paid via</span>
                <div class="cl-methods" role="radiogroup" aria-label="Paid via">
                    @foreach ($methods as $method)
                        <input type="radio" name="payment_method_id" id="cl-m-{{ $method->id }}" value="{{ $method->id }}" @checked($defaultMethod && $method->id === $defaultMethod->id)>
                        <label for="cl-m-{{ $method->id }}">{{ $method->name }}</label>
                    @endforeach
                </div>
            </div>

            <div class="row g-2">
                <div class="col-6">
                    <label class="cl-label" for="cl-date">Date paid</label>
                    <input type="date" name="paid_on" id="cl-date" class="form-control" value="{{ $today->toDateString() }}" max="{{ $today->toDateString() }}" required>
                </div>
                <div class="col-6">
                    <label class="cl-label" for="cl-ref">Reference</label>
                    <input type="text" name="reference" id="cl-ref" class="form-control" maxlength="150" placeholder="MK…" autocomplete="off">
                </div>
            </div>

            <div class="cl-alloc" id="cl-alloc" aria-live="polite"></div>

            <label class="d-none align-items-center gap-2" id="cl-fee-wrap" style="min-height:44px">
                <input type="checkbox" class="form-check-input m-0" id="cl-fee-check" style="width:22px;height:22px">
                <span>Also record <span id="cl-fee-label"></span> fee from the same payment: <b id="cl-fee-amount"></b></span>
            </label>

            <div class="d-flex gap-2">
                <button type="submit" class="cl-btn cl-btn-s flex-grow-1" style="min-height:52px">Save</button>
                <button type="submit" class="cl-btn cl-btn-p flex-grow-1" style="min-height:52px" id="cl-save-next">Save &amp; next member</button>
            </div>
        </form>
    </div>
</div>

@if ($undo && ($undo['expires'] ?? 0) > now()->timestamp)
    <div class="cl-toast" role="status" id="cl-toast">
        <span class="flex-grow-1 small">{{ $undo['text'] }}</span>
        <form method="POST" action="{{ route('collect.undo') }}" class="m-0">
            @csrf
            <button type="submit">Undo</button>
        </form>
    </div>
@endif
@endsection

@push("page_scripts")
    @include('partials.notification')
    @php
        $jsFees = collect($unpaid)->concat($paid)->map(fn ($r) => [
            'id' => $r['member']->id, 'name' => $r['member']->name, 'owed' => $r['owed'],
            'month' => $r['month_balance'], 'monthAmount' => $r['month_amount'], 'items' => $r['items'],
        ])->values();
        $jsUnpaidOrder = $unpaid->map(fn ($r) => $r['member']->id)->values();
        $jsLoans = collect($loans['overdue'])->concat($loans['due'])->map(fn ($r) => [
            'id' => $r['loan']->id, 'memberId' => $r['member']->id, 'name' => $r['member']->name,
            'label' => ($r['loan']->loanType?->name ?? 'Loan').' '.formatAmount($r['loan']->effectiveAmount()),
            'overdue' => $r['overdue'], 'installment' => $r['installment'], 'outstanding' => $r['outstanding'],
            'next' => $r['next'] ? $r['next']->balance() : 0, 'items' => $r['items'],
        ])->values();
    @endphp
    <script>
    document.addEventListener('DOMContentLoaded', () => {
        const fees = @json($jsFees);
        const unpaidOrder = @json($jsUnpaidOrder);
        const loans = @json($jsLoans);
        const feeTypeId = @json($feeType?->id);
        const loanTypeId = @json($loanType?->id);
        const monthName = @json($month->format('F'));
        const openId = @json($open);

        const nf = new Intl.NumberFormat('en-US');
        const $ = (id) => document.getElementById(id);
        const sheetEl = $('cl-sheet');
        const sheet = bootstrap.Offcanvas.getOrCreateInstance(sheetEl);
        const amountInput = $('cl-amount');
        let current = null; // {kind:'fee'|'loan', data}

        const initials = (n) => n.trim().split(/\s+/).map(w => w[0]).slice(0, 2).join('').toUpperCase();
        const parse = (v) => Number(String(v).replace(/[^0-9.]/g, '')) || 0;

        function setAmount(v) {
            amountInput.value = v > 0 ? nf.format(Math.round(v)) : '';
            $('cl-amount-raw').value = v > 0 ? Math.round(v) : '';
            renderQuick(); renderAlloc();
        }

        function renderQuick() {
            const box = $('cl-quick');
            const chips = [];
            if (current.kind === 'fee') {
                const d = current.data;
                if (d.month > 0) chips.push([monthName + ' ' + nf.format(d.month), d.month]);
                if (d.owed > d.month) chips.push(['All ' + nf.format(d.owed), d.owed]);
                if (d.monthAmount > 0) chips.push([nf.format(d.monthAmount * 2), d.monthAmount * 2]);
            } else {
                const d = current.data;
                if (d.next > 0) chips.push(['1 installment', d.next]);
                if (d.overdue > 0) chips.push(['All overdue', d.overdue]);
                if (d.outstanding > 0) chips.push(['Pay off', d.outstanding]);
            }
            const val = parse(amountInput.value);
            box.innerHTML = '';
            const seen = new Set();
            chips.forEach(([label, v]) => {
                if (seen.has(Math.round(v))) return; seen.add(Math.round(v));
                const b = document.createElement('button');
                b.type = 'button';
                b.className = 'cl-chip' + (Math.round(v) === Math.round(val) ? ' on' : '');
                b.textContent = label;
                b.addEventListener('click', () => setAmount(v));
                box.appendChild(b);
            });
        }

        function renderAlloc() {
            const box = $('cl-alloc');
            let left = parse(amountInput.value);
            const items = current.data.items || [];
            box.innerHTML = '';
            const head = document.createElement('b');
            head.className = 'd-block mb-1';
            head.textContent = current.kind === 'fee' ? 'Where it goes (fines first)' : 'Where it goes (penalties first)';
            box.appendChild(head);
            if (!left) { const p = document.createElement('div'); p.textContent = 'Enter an amount.'; box.appendChild(p); return; }
            let shown = 0;
            for (const it of items) {
                if (left <= 0) break;
                const take = Math.min(left, it.amount);
                left -= take; shown++;
                const row = document.createElement('div');
                const a = document.createElement('span'); a.textContent = it.label + (take < it.amount ? ' (part)' : '');
                const b = document.createElement('span'); b.textContent = nf.format(Math.round(take));
                row.append(a, b); box.appendChild(row);
            }
            if (left > 0) {
                const row = document.createElement('div');
                const a = document.createElement('span'); a.textContent = current.kind === 'fee' ? 'Credit (paid ahead)' : 'More than owed';
                const b = document.createElement('span'); b.textContent = nf.format(Math.round(left));
                if (current.kind === 'loan') row.className = 'text-danger';
                row.append(a, b); box.appendChild(row);
            }
            if (!shown && !left) { const p = document.createElement('div'); p.textContent = 'Nothing owed.'; box.appendChild(p); }
        }

        function nextUnpaidAfter(memberId) {
            const i = unpaidOrder.indexOf(memberId);
            return i >= 0 && i + 1 < unpaidOrder.length ? unpaidOrder[i + 1] : null;
        }

        function openFee(memberId) {
            const d = fees.find(f => f.id === memberId); if (!d || !feeTypeId) return;
            current = { kind: 'fee', data: d };
            $('cl-member').value = d.id; $('cl-type').value = feeTypeId;
            $('cl-loan').disabled = true; $('cl-fee-raw').disabled = true;
            $('cl-initials').textContent = initials(d.name);
            $('cl-sheet-title').textContent = d.name;
            $('cl-subtitle').textContent = 'Monthly fee · owes ' + nf.format(Math.round(d.owed));
            $('cl-loan-stats').classList.add('d-none');
            $('cl-fee-wrap').classList.replace('d-flex', 'd-none');
            const next = nextUnpaidAfter(d.id);
            $('cl-save-next').classList.toggle('d-none', !next);
            $('cl-save-next').dataset.next = next || '';
            setAmount(d.month > 0 ? d.month : 0);
            sheet.show();
        }

        function openLoan(loanId) {
            const d = loans.find(l => l.id === loanId); if (!d || !loanTypeId) return;
            current = { kind: 'loan', data: d };
            $('cl-member').value = d.memberId; $('cl-type').value = loanTypeId;
            $('cl-loan').disabled = false; $('cl-loan').value = d.id;
            $('cl-initials').textContent = initials(d.name);
            $('cl-sheet-title').textContent = d.name;
            $('cl-subtitle').textContent = 'Loan repayment · ' + d.label;
            $('cl-loan-stats').classList.remove('d-none');
            $('cl-s-overdue').textContent = nf.format(Math.round(d.overdue));
            $('cl-s-inst').textContent = nf.format(Math.round(d.installment));
            $('cl-s-left').textContent = nf.format(Math.round(d.outstanding));
            const fee = fees.find(f => f.id === d.memberId);
            const feeAmt = fee ? fee.month : 0;
            const wrap = $('cl-fee-wrap');
            wrap.classList.toggle('d-none', !(feeAmt > 0)); wrap.classList.toggle('d-flex', feeAmt > 0);
            $('cl-fee-check').checked = false; $('cl-fee-raw').disabled = true; $('cl-fee-raw').value = feeAmt;
            $('cl-fee-label').textContent = monthName; $('cl-fee-amount').textContent = nf.format(Math.round(feeAmt));
            $('cl-save-next').classList.add('d-none');
            setAmount(d.overdue > 0 ? Math.min(d.overdue, d.next || d.overdue) : d.next);
            sheet.show();
        }

        amountInput.addEventListener('input', () => {
            const v = parse(amountInput.value);
            amountInput.value = v ? nf.format(v) : '';
            $('cl-amount-raw').value = v || '';
            renderQuick(); renderAlloc();
        });
        $('cl-fee-check').addEventListener('change', (e) => { $('cl-fee-raw').disabled = !e.target.checked; });
        $('cl-save-next').addEventListener('click', () => {
            const n = $('cl-save-next').dataset.next;
            $('cl-next').disabled = !n; $('cl-next').value = n || '';
        });
        $('cl-form').addEventListener('submit', (e) => {
            if (!parse(amountInput.value)) { e.preventDefault(); amountInput.focus(); return; }
            e.submitter && (e.submitter.disabled = true);
        });
        sheetEl.addEventListener('shown.bs.offcanvas', () => amountInput.select());
        sheetEl.addEventListener('hidden.bs.offcanvas', () => { $('cl-next').disabled = true; });

        document.querySelectorAll('[data-record-fee]').forEach(b => b.addEventListener('click', () => openFee(Number(b.dataset.recordFee))));
        document.querySelectorAll('[data-record-loan]').forEach(b => b.addEventListener('click', () => openLoan(Number(b.dataset.recordLoan))));
        document.querySelectorAll('[data-filter]').forEach(b => b.addEventListener('click', () => {
            document.querySelectorAll('[data-filter]').forEach(x => x.classList.toggle('on', x === b));
            document.querySelectorAll('[data-list]').forEach(l => l.classList.toggle('d-none', l.dataset.list !== b.dataset.filter));
        }));

        if (openId) openFee(openId);

        const toast = $('cl-toast');
        if (toast) setTimeout(() => toast.remove(), 20000);
    });
    </script>
@endpush
