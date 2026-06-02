<header class="topbar" role="banner">
    <div class="topbar-inner">

        <a class="brand" href="{{ route('home') }}" aria-label="جمعتكم — الرئيسية">
            <span class="brand-mark" aria-hidden="true">🎯</span>
            <span class="brand-copy">
                <span class="brand-title">جمعتكم</span>
                <span class="brand-tag">مسابقات وتحديات</span>
            </span>
        </a>

        <div class="nav-shell">
            <nav class="nav" aria-label="التنقل الرئيسي">
                <a href="{{ route('home') }}"
                   class="{{ request()->routeIs('home') ? 'active' : '' }}"
                   @if(request()->routeIs('home')) aria-current="page" @endif>الرئيسية</a>

                @foreach($navPaths ?? [] as $navPath)
                    @php $isActive = request()->route('slug') === $navPath->slug; @endphp
                    <a href="{{ route('path.show', $navPath->slug) }}"
                       class="{{ $isActive ? 'active' : '' }}"
                       @if($isActive) aria-current="page" @endif>{{ $navPath->label }}</a>
                @endforeach

                <a href="{{ route('leaderboard') }}"
                   class="{{ request()->routeIs('leaderboard') ? 'active' : '' }}"
                   @if(request()->routeIs('leaderboard')) aria-current="page" @endif>الصدارة</a>
            </nav>
        </div>

        <div class="top-actions">
            @auth
                <a href="{{ route('profile') }}" class="login-btn login-btn--profile">
                    <span class="login-btn-name">{{ auth()->user()->name }}</span>
                    <span class="login-btn-points">{{ number_format(auth()->user()->total_points) }}</span>
                </a>
                <form method="POST" action="{{ route('logout') }}" class="topbar-logout-form">
                    @csrf
                    <button type="submit" class="signup-btn signup-btn--ghost">خروج</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="login-btn">دخول</a>
                <a href="{{ route('signup') }}" class="signup-btn">حساب جديد</a>
            @endauth
        </div>

    </div>
</header>
