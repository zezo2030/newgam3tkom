@extends('layouts.app')

@section('title', $game->title)

@section('content')

{{-- Breadcrumb --}}
@php
    $category = $game->category;
    $path = $category?->path;
@endphp
<nav class="breadcrumb" aria-label="مسار التنقل">
    <a href="{{ route('home') }}">الرئيسية</a>
    @if($path)
        <span aria-hidden="true">‹</span>
        <a href="{{ route('path.show', $path->slug) }}">{{ $path->label }}</a>
    @endif
    @if($category)
        <span aria-hidden="true">‹</span>
        <a href="{{ route('category.show', [$path->slug, $category->id]) }}">{{ $category->name }}</a>
    @endif
    <span aria-hidden="true">‹</span>
    <span aria-current="page">{{ $game->title }}</span>
</nav>

<div class="game-play-wrapper">
    {{-- Game header --}}
    <div class="game-header card">
        <span class="game-header-icon" aria-hidden="true">{{ $game->icon }}</span>
        <div>
            <h1 class="game-header-title">{{ $game->title }}</h1>
            <span class="points-badge">⭐ {{ $game->points }} نقطة</span>
        </div>
    </div>

    @if($game->is_playable && $category && str_contains($category->name, 'التفاعلية'))
        <div class="live-room-card card">
            <div>
                <h2>لعب مباشر مع الأصدقاء</h2>
                <p>أنشئ غرفة بكود وشارك الرابط. كل اللاعبين المسجلين يشاهدون نفس السؤال وتظهر النقاط مباشرة.</p>
            </div>
            @auth
                <form method="POST" action="{{ route('live-rooms.store', $game->id) }}">
                    @csrf
                    <button class="btn btn-primary" type="submit">إنشاء غرفة مباشرة</button>
                </form>
            @else
                <a class="btn btn-primary" href="{{ route('login') }}">سجّل الدخول للعب المباشر</a>
            @endauth
        </div>
    @endif

    {{-- Play area --}}
    @if($game->is_playable)
        <div id="play-question" class="play-area card" role="region" aria-live="polite" aria-label="منطقة اللعب">
            {{-- PLAY.init() renders question content here via JS --}}
            <div class="loading">جارٍ تحميل الأسئلة...</div>
        </div>
    @else
        <div class="play-area card text-center">
            <p class="text-muted">هذه اللعبة غير متاحة للعب حاليًا.</p>
            <a href="{{ url()->previous() }}" class="btn btn-ghost">العودة</a>
        </div>
    @endif
</div>

@endsection

@push('styles')
<style>
.breadcrumb {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 12px 18px;
    font-size: .88rem;
    color: var(--muted);
}
.breadcrumb a { color: var(--coral-deep); text-decoration: none; font-weight: 700; }
.breadcrumb a:hover { color: var(--coral); }

.game-play-wrapper { padding: 0 18px 32px; max-width: 720px; margin: 0 auto; }

.game-header {
    display: flex;
    align-items: center;
    gap: 16px;
    margin-bottom: 20px;
    border-inline-start: 4px solid var(--coral);
}
.live-room-card {
    border-inline-start: 4px solid var(--amber);
}
.game-header-icon  { font-size: 2.4rem; }
.game-header-title { font-size: 1.3rem; font-weight: 900; margin: 0 0 6px; }

.play-area { min-height: 260px; }
.live-room-card {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 18px;
    margin-bottom: 20px;
}
.live-room-card h2 {
    margin: 0 0 6px;
    font-size: 1rem;
    font-weight: 900;
}
.live-room-card p {
    margin: 0;
    color: var(--muted);
    font-size: .9rem;
    font-weight: 700;
    line-height: 1.6;
}
@media (max-width: 680px) {
    .live-room-card { align-items: stretch; flex-direction: column; }
}

/* Question layout */
.question-number { font-size: .85rem; color: var(--muted); font-weight: 700; margin-bottom: 14px; }
.question-text   { font-size: 1.15rem; font-weight: 700; margin-bottom: 22px; line-height: 1.6; }

.options { display: flex; flex-direction: column; gap: 10px; }
.option-btn {
    background: var(--bg);
    border: 2px solid var(--line);
    border-radius: 14px;
    padding: 13px 18px;
    font-family: inherit;
    font-size: 1rem;
    font-weight: 600;
    cursor: pointer;
    text-align: right;
    transition: border-color .15s, background .15s, transform .1s;
    direction: rtl;
}
.option-btn:hover  { border-color: var(--coral); background: rgba(11,107,83,.06); }
.option-btn.selected {
    border-color: var(--coral);
    background: linear-gradient(135deg, rgba(11,107,83,.12), rgba(45,159,111,.08));
    color: var(--coral-deep);
}

.timer {
    margin-top: 18px;
    font-size: 1.05rem;
    font-weight: 700;
    color: var(--orange);
}

/* Loading / error states */
.loading, .error {
    text-align: center;
    padding: 40px 16px;
    color: var(--muted);
    font-weight: 600;
}
.error { color: #e53e3e; }

/* Results */
.results { text-align: center; padding: 16px; }
.score {
    font-size: 3rem;
    font-weight: 900;
    background: linear-gradient(135deg, var(--coral), var(--amber));
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    margin-bottom: 8px;
}
.points-earned {
    font-size: 1.3rem;
    font-weight: 800;
    color: var(--orange);
    margin-bottom: 12px;
}
.badge, .replay-note {
    font-size: .95rem;
    font-weight: 700;
    margin-bottom: 16px;
    color: var(--muted);
}
.badge { color: var(--green); }

.correct-answers { margin: 16px 0; }
.answer-reveal {
    background: var(--bg);
    border-radius: 10px;
    padding: 8px 14px;
    font-size: .88rem;
    margin-bottom: 6px;
    text-align: right;
}
</style>
@endpush

@if($game->is_playable)
@php
    $questionsPayload = $game->questions->map(fn ($q) => [
        'id'         => $q->id,
        'text'       => $q->text,
        'options'    => $q->options,
        'points'     => $q->points,
        'time_limit' => $q->time_limit,
    ])->values();
@endphp
@push('scripts')
@vite('resources/js/play.js')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const questions = {!! json_encode($questionsPayload, JSON_UNESCAPED_UNICODE) !!};
        PLAY.init({{ $game->id }}, questions);
    });
</script>
@endpush
@endif
