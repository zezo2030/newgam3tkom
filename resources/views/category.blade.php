@extends('layouts.app')

@section('title', $category->name . ' — ' . $path->label)

@section('content')
@php
    use App\Support\IslamicPalette;

    [$catA, $catB] = IslamicPalette::colorsForCategory($path, $category);
@endphp

{{-- Breadcrumb --}}
<nav class="breadcrumb" aria-label="مسار التنقل">
    <a href="{{ route('home') }}">الرئيسية</a>
    <span aria-hidden="true">‹</span>
    <a href="{{ route('path.show', $path->slug) }}">{{ $path->label }}</a>
    <span aria-hidden="true">‹</span>
    <span aria-current="page">{{ $category->name }}</span>
</nav>

{{-- Category hero --}}
<section class="cat-hero"
         aria-labelledby="cat-title"
         style="--cat-a:{{ $catA }};--cat-b:{{ $catB }};">
    <div class="cat-hero-art" aria-hidden="true">{{ $category->icon }}</div>
    <div class="cat-hero-body">
        <h1 id="cat-title" class="cat-hero-title">{{ $category->name }}</h1>
        <div class="cat-hero-tags">
            @if($category->badge)
                <span class="cat-hero-tag">{{ $category->badge }}</span>
            @endif
            @if($category->players_label)
                <span class="cat-hero-tag">{{ $category->players_label }}</span>
            @endif
        </div>
    </div>
</section>

{{-- Games grid --}}
<section class="zone-games-section" aria-label="ألعاب {{ $category->name }}">
    <h2 class="zone-games-title">اختر اللعبة</h2>
    <div class="zone-cards-grid">
        @forelse($category->games as $game)
            @if($game->is_published)
                <a href="{{ $game->is_playable ? route('game.show', $game->id) : url()->current() }}"
                   class="zone-card {{ !$game->is_playable ? 'zone-card--soon' : '' }}"
                   @if(!$game->is_playable) aria-disabled="true" tabindex="-1" @endif>
                    <div class="zone-card-top">
                        <span class="zone-card-icon" aria-hidden="true">{{ $game->icon ?? '🎮' }}</span>
                        <div class="zone-card-badges">
                            <span class="points-badge">⭐ +{{ $game->points }}</span>
                            @if(!$game->is_playable)
                                <span class="soon-badge">قريبًا</span>
                            @endif
                        </div>
                    </div>
                    <h3 class="zone-card-title">{{ $game->title }}</h3>
                    <div class="zone-card-preview">
                        <span>{{ $game->questions_count }} أسئلة</span>
                        <span>{{ $game->type_label }}</span>
                    </div>
                    @if($game->is_playable)
                        <span class="zone-card-play">العب الآن ←</span>
                    @else
                        <span class="zone-card-lock">تحتاج أسئلة قبل التشغيل</span>
                    @endif
                </a>
            @endif
        @empty
            <div class="zone-empty text-muted text-center" style="grid-column:1/-1">
                <p>لا توجد ألعاب في هذا التصنيف بعد.</p>
                <p style="font-size:.88rem">تابعنا قريبًا!</p>
            </div>
        @endforelse
    </div>
</section>

@endsection

@push('styles')
<style>
.breadcrumb {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 14px 22px;
    font-size: .88rem;
    color: var(--muted);
}
.breadcrumb a { color: var(--coral-deep); text-decoration: none; font-weight: 700; }
.breadcrumb a:hover { color: var(--coral); text-decoration: underline; }

/* Category hero */
.cat-hero {
    display: flex;
    align-items: center;
    gap: 22px;
    margin: 0 18px 24px;
    border-radius: var(--radius);
    background: linear-gradient(135deg, var(--cat-a, var(--blue)), var(--cat-b, var(--purple)));
    color: #fff;
    padding: 30px 28px;
    position: relative;
    overflow: hidden;
}
.cat-hero::after {
    content: '';
    position: absolute;
    inset: 0;
    background-image: radial-gradient(circle, rgba(255,255,255,.12) 0 2px, transparent 3px);
    background-size: 70px 70px;
    pointer-events: none;
}
.cat-hero-art {
    font-size: 3.5rem;
    flex-shrink: 0;
    position: relative;
    z-index: 2;
}
.cat-hero-body { position: relative; z-index: 2; }
.cat-hero-title { font-size: clamp(1.4rem, 3.5vw, 2rem); font-weight: 900; margin: 0 0 10px; }
.cat-hero-tags { display: flex; gap: 8px; flex-wrap: wrap; }
.cat-hero-tag {
    background: rgba(255,255,255,.22);
    border: 1px solid rgba(255,255,255,.35);
    border-radius: 50px;
    padding: 4px 14px;
    font-size: .82rem;
    font-weight: 700;
}

/* Games section */
.zone-games-section { padding: 0 18px 36px; }
.zone-games-title {
    font-size: 1.15rem;
    font-weight: 800;
    margin: 0 0 16px;
}
.zone-cards-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
    gap: 14px;
}
.zone-card {
    display: flex;
    flex-direction: column;
    gap: 10px;
    background: var(--white);
    border: 1px solid var(--line);
    border-radius: 20px;
    padding: 20px;
    text-decoration: none;
    color: inherit;
    box-shadow: var(--soft);
    transition: transform .18s, box-shadow .18s, border-color .18s;
    min-height: 130px;
}
.zone-card:hover:not(.zone-card--soon) {
    transform: translateY(-4px);
    box-shadow: var(--shadow);
    border-color: rgba(11,107,83,.28);
}
.zone-card--soon { opacity: .65; pointer-events: none; }

.zone-card-top { display: flex; align-items: flex-start; justify-content: space-between; gap: 8px; }
.zone-card-icon { font-size: 2rem; }
.zone-card-badges { display: flex; flex-direction: column; gap: 4px; align-items: flex-end; }
.soon-badge {
    font-size: .72rem;
    font-weight: 700;
    background: var(--line);
    color: var(--muted);
    border-radius: 50px;
    padding: 2px 8px;
}
.zone-card-title {
    font-size: 1rem;
    font-weight: 800;
    margin: 0;
    flex: 1;
    line-height: 1.4;
}
.zone-card-preview {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
}
.zone-card-preview span {
    background: rgba(11,107,83,.08);
    border: 1px solid rgba(11,107,83,.14);
    border-radius: 999px;
    color: #064a3a;
    font-size: .75rem;
    font-weight: 800;
    padding: 4px 9px;
}
.zone-card-play {
    font-size: .82rem;
    font-weight: 700;
    color: var(--coral);
    margin-top: auto;
}
.zone-card-lock {
    color: #7b849e;
    font-size: .8rem;
    font-weight: 800;
    margin-top: auto;
}
.zone-empty { padding: 40px 16px; }
</style>
@endpush
