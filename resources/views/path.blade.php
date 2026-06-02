@extends('layouts.app')

@section('title', $path->title ?? $path->label)

@section('content')
@php
    use App\Support\IslamicPalette;

    // مسارات «العوالم» (عالمان لكل مسار) تستخدم تصميم البطاقات بالصور،
    // وبقية المسارات تستخدم التصميم الديناميكي (هيرو + تصنيفات + ألعاب).
    $zoneSlugs = ['games', 'challenges', 'science', 'tests'];
    $isZone = in_array($path->slug, $zoneSlugs, true);
@endphp

@if($isZone)
{{-- ═══════════ تصميم العوالم — هيرو أخضر + بطاقات عوالم ═══════════ --}}
@php
    $isGamesPath = IslamicPalette::usesIslamicColors($path);
    $hero = $isGamesPath ? IslamicPalette::hero() : [
        'a' => $path->brand_color_a ?? IslamicPalette::HERO_A,
        'b' => $path->brand_color_b ?? IslamicPalette::HERO_B,
        'c' => $path->brand_color_c ?? IslamicPalette::HERO_C,
    ];
    $zoneA = $hero['a'];
    $zoneB = $hero['b'];
    $zoneC = $hero['c'];
    $totalGames = $path->categories->sum(fn ($c) => $c->games->count());
@endphp

<section class="zone-path zone-path--{{ $path->slug }}"
         style="--zp-a:{{ $zoneA }};--zp-b:{{ $zoneB }};--zp-c:{{ $zoneC }};">

    <header class="zone-path-hero">
        <span class="zone-path-glow" aria-hidden="true"></span>
        <div class="zone-path-hero-inner">
            <nav class="zone-path-crumb" aria-label="مسار التنقل">
                <a href="{{ route('home') }}">الرئيسية</a>
                <span aria-hidden="true">‹</span>
                <span aria-current="page">{{ $path->label }}</span>
            </nav>
            <div class="zone-path-hero-main">
                <span class="zone-path-emoji" aria-hidden="true">{{ $path->emoji ?? '🎮' }}</span>
                <div>
                    <p class="zone-path-eyebrow">مسار {{ $path->label }}</p>
                    <h1 class="zone-path-title">{{ $path->title ?? $path->label }}</h1>
                    <p class="zone-path-intro">{{ $path->intro ?? 'مسارات متنوعة تجمع بين التفكير والمنافسة والتفاعل' }}</p>
                </div>
            </div>
            <dl class="zone-path-quick" aria-label="ملخص المسار">
                <div>
                    <dt>عوالم</dt>
                    <dd>{{ $path->categories->count() }}</dd>
                </div>
                <div>
                    <dt>ألعاب</dt>
                    <dd>{{ $totalGames }}</dd>
                </div>
                <div class="zone-path-quick--gold">
                    <dt>نقاط</dt>
                    <dd>+⭐</dd>
                </div>
            </dl>
        </div>
    </header>

    <div class="zone-path-body">
        <div class="zone-path-head">
            <h2>اختر عالمك</h2>
            <p>كل عالم يضم ألعاباً مختلفة — ادخل وابدأ التحدّي</p>
        </div>

        <div class="zone-path-worlds">
            @forelse($path->categories as $category)
                @php
                    [$worldA, $worldB] = $isGamesPath
                        ? IslamicPalette::worldPair($loop->index)
                        : [$category->color_from ?? $zoneA, $category->color_to ?? $zoneB];
                    $gameCount = $category->games->count();
                @endphp
                <a class="zone-world-card"
                   href="{{ route('category.show', [$path->slug, $category->id]) }}"
                   style="--world-a:{{ $worldA }};--world-b:{{ $worldB }};"
                   aria-label="{{ $category->name }} — {{ $gameCount }} لعبة">
                    <span class="zone-world-sheen" aria-hidden="true"></span>
                    <span class="zone-world-pattern" aria-hidden="true"></span>
                    <div class="zone-world-top">
                        <span class="zone-world-icon" aria-hidden="true">{{ $category->icon }}</span>
                        @if($category->badge)
                            <span class="zone-world-badge">{{ $category->badge }}</span>
                        @endif
                    </div>
                    <div class="zone-world-body">
                        <h3 class="zone-world-name">{{ $category->name }}</h3>
                        <p class="zone-world-meta">
                            @if($category->players_label)<span>{{ $category->players_label }}</span>@endif
                            <span>{{ $gameCount }} لعبة</span>
                        </p>
                        <ul class="zone-world-games" aria-label="معاينة الألعاب">
                            @foreach($category->games->take(4) as $game)
                                <li><span class="zone-world-game-ico" aria-hidden="true">{{ $game->icon }}</span>{{ $game->title }}</li>
                            @endforeach
                            @if($gameCount > 4)
                                <li class="zone-world-more">+{{ $gameCount - 4 }} أخرى</li>
                            @endif
                        </ul>
                    </div>
                    <span class="zone-world-cta">
                        ادخل العلم
                        <span class="zone-world-arrow" aria-hidden="true">←</span>
                    </span>
                </a>
            @empty
                <p class="zone-path-empty">لا توجد تصنيفات بعد.</p>
            @endforelse
        </div>

        @if(!empty($path->steps) && count($path->steps))
            <aside class="zone-path-steps" aria-labelledby="zone-steps-title">
                <h2 id="zone-steps-title">كيف تلعب؟</h2>
                <ol>
                    @foreach($path->steps as $step)
                        <li>{{ $step }}</li>
                    @endforeach
                </ol>
            </aside>
        @endif
    </div>
</section>

@else
{{-- ═══════════ التصميم الديناميكي (إسلاميات / العائلة / المواسم) ═══════════ --}}
@php
    $isFamilyPath = $path->slug === 'family' || str_contains($path->label, 'عائلة');
    $dynA = $path->brand_color_a ?? ($isFamilyPath ? '#ff3d75' : '#0B6B53');
    $dynB = $path->brand_color_b ?? ($isFamilyPath ? '#8b35ff' : '#2d9f6f');
    $dynC = $path->brand_color_c ?? ($isFamilyPath ? '#ffb347' : '#ffd13b');
    $pathPageClass = 'path-page path-page--' . $path->slug . ($isFamilyPath ? ' path-page--family' : '');
@endphp

@push('styles')
@if($isFamilyPath)
<style>main#main-content{background:linear-gradient(180deg,#fff8fc 0%,#f6f2ff 42%,#fbfcff 100%);}</style>
@endif
@endpush

<div class="dynamic-route-page {{ $pathPageClass }}">

<section class="dynamic-hero" style="--dyn-a:{{ $dynA }};--dyn-b:{{ $dynB }};--dyn-c:{{ $dynC }}">
    <div class="dynamic-hero-content">
        <div class="dynamic-breadcrumb">
            <span aria-hidden="true">{{ $path->emoji }}</span>
            <a href="{{ route('home') }}" style="color:inherit;text-decoration:none">الرئيسية</a>
            <span>/</span>
            <span>{{ $path->title ?? $path->label }}</span>
        </div>
        <h2>{{ $path->title ?? $path->label }}</h2>
        <p>{{ $path->intro }}</p>
        <div class="dynamic-actions">
            <a class="dynamic-primary" href="#dynCategoriesSection">ابدأ الآن</a>
            <a class="dynamic-secondary" href="#dynContentSection">استكشف التصنيفات</a>
        </div>
    </div>
    <div class="dynamic-art">
        <div class="dynamic-art-box" aria-hidden="true">{{ $path->emoji }}</div>
    </div>
</section>

<section id="dynCategoriesSection" class="dynamic-section">
    <div class="dynamic-section-head"><h2>اختر التصنيف</h2></div>
    <div class="dynamic-categories">
        @foreach($path->categories as $category)
            <article class="dynamic-cat {{ $loop->first ? 'active-cat' : '' }}"
                     data-cat="{{ $category->id }}"
                     style="--ca:{{ $category->color_from ?? $dynA }};--cb:{{ $category->color_to ?? $dynB }}">
                <div class="dynamic-cat-icon">{{ $category->icon }}</div>
                <h3>{{ $category->name }}</h3>
            </article>
        @endforeach
    </div>
</section>

<section id="dynContentSection" class="dynamic-content-panel">
    @foreach($path->categories as $category)
        @php
            $ca = $category->color_from ?? $dynA;
            $cb = $category->color_to ?? $dynB;
        @endphp
        <div class="dyn-content-block {{ $loop->first ? 'active' : '' }}" data-block="{{ $category->id }}">
            <div class="dynamic-selected-head" style="--sa:{{ $ca }};--sb:{{ $cb }}">
                <div class="dynamic-selected-title">
                    <div class="dynamic-selected-icon">{{ $category->icon }}</div>
                    <h2>{{ $category->name }}</h2>
                </div>
                <div class="dynamic-selected-stats">
                    <span>🎮 {{ $category->games->count() }} عناصر</span>
                    @if($category->badge)<span>{{ $category->badge }}</span>@endif
                    @if($category->players_label)<span>{{ $category->players_label }}</span>@endif
                </div>
            </div>
            <div class="dynamic-cards-grid">
                @forelse($category->games as $game)
                    <a class="dynamic-item-card" href="{{ route('game.show', $game->id) }}"
                       data-icon="{{ $game->icon }}" style="--ia:{{ $ca }};--ib:{{ $cb }}">
                        <h3>{{ $game->icon }} {{ $game->title }}</h3>
                        <div class="dynamic-card-bottom">
                            <span>⭐ +{{ $game->points }}</span>
                            <span class="dyn-play" aria-hidden="true">▶</span>
                        </div>
                    </a>
                @empty
                    <p class="text-muted">لا توجد ألعاب في هذا التصنيف بعد.</p>
                @endforelse
            </div>
        </div>
    @endforeach
</section>

<section class="dynamic-bottom-layout">
    <div class="dynamic-panel">
        <h2>🔥 الأكثر تفاعلًا</h2>
        <div class="dynamic-list">
            @forelse($path->popular ?? [] as $item)
                <div class="dynamic-list-item">
                    <div class="dynamic-list-icon">🔥</div>{{ $item }}
                </div>
            @empty
                <div class="dynamic-list-item"><div class="dynamic-list-icon">🔥</div>ابدأ أول مسابقة</div>
            @endforelse
        </div>
    </div>
    <div class="dynamic-panel">
        <h2>💡 طريقة المشاركة</h2>
        <div class="dynamic-list">
            @forelse($path->steps ?? [] as $i => $step)
                <div class="dynamic-list-item">
                    <div class="dynamic-list-icon">{{ $i + 1 }}</div>{{ $step }}
                </div>
            @empty
                <div class="dynamic-list-item"><div class="dynamic-list-icon">1</div>اختر تصنيفًا وابدأ اللعب</div>
            @endforelse
        </div>
    </div>
</section>

</div>

@push('scripts')
<script>
    document.querySelectorAll('#dynCategoriesSection .dynamic-cat').forEach(function (cat) {
        cat.addEventListener('click', function () {
            var id = cat.dataset.cat;
            document.querySelectorAll('#dynCategoriesSection .dynamic-cat')
                .forEach(function (c) { c.classList.toggle('active-cat', c === cat); });
            document.querySelectorAll('#dynContentSection .dyn-content-block')
                .forEach(function (b) { b.classList.toggle('active', b.dataset.block === id); });
        });
    });
</script>
@endpush

@endif

@endsection
