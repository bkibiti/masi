{{-- Phone / tablet bottom tab bar (hidden on desktop). Tabs depend on what the user can do. --}}
@php
    $user = Auth::user();
    $isAdmin = $user->can('Record Payments');
    $tabs = [];
    $tabs[] = ['Home', 'bi-house-door', route('home'), request()->routeIs('home')];
    if ($isAdmin) {
        if ($user->can('View Contributions')) {
            $tabs[] = ['Contributions', 'bi-journal-check', route('contributions.register'), request()->routeIs('contributions.register')];
        }
        $tabs[] = ['Collect', 'bi-wallet2', route('collect.index'), request()->routeIs('collect.*')];
        if ($user->can('View Loans')) {
            $tabs[] = ['Loans', 'bi-cash-coin', route('loans.index'), request()->routeIs('loans.*')];
        }
    } elseif ($user->member) {
        $tabs[] = ['My statement', 'bi-file-earmark-text', route('account.statement'), request()->routeIs('account.statement*')];
        $tabs[] = ['My loans', 'bi-cash-coin', route('account.loans.index'), request()->routeIs('account.loans.*')];
    }
@endphp
<nav class="masi-tabbar" aria-label="Main">
    @foreach ($tabs as [$label, $icon, $url, $active])
        <a href="{{ $url }}" class="masi-tab {{ $active ? 'active' : '' }}" @if ($active) aria-current="page" @endif>
            <i class="bi {{ $icon }}" aria-hidden="true"></i><span>{{ $label }}</span>
        </a>
    @endforeach
    <a href="#" class="masi-tab" data-lte-toggle="sidebar" role="button" aria-label="More: open the full menu">
        <i class="bi bi-list" aria-hidden="true"></i><span>More</span>
    </a>
</nav>
