@extends('layouts.app')

@section('title', 'غرفة ' . $room->code)

@section('content')
@php
    $game = $room->game;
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
    <span aria-current="page">غرفة مباشرة</span>
</nav>

<section class="live-room-shell"
         data-room-code="{{ $room->code }}"
         data-state-url="{{ route('live-rooms.state', $room->code) }}"
         data-start-url="{{ route('live-rooms.start', $room->code) }}"
         data-answer-url="{{ route('live-rooms.answer', $room->code) }}">
    <div class="live-room-head card">
        <div>
            <p class="live-room-eyebrow">{{ $game->icon }} {{ $game->title }}</p>
            <h1>غرفة مباشرة: {{ $room->code }}</h1>
            <p>شارك الكود أو رابط الصفحة مع صديق مسجل. السؤال يتغير للجميع بعد إجابة كل اللاعبين.</p>
        </div>
        <button class="btn btn-primary" type="button" id="live-copy-link">نسخ الرابط</button>
    </div>

    @if(! $participant)
        <div class="card text-center">
            <p class="text-muted">بدأت الغرفة بالفعل، ولا يمكن الانضمام بعد بدء اللعب.</p>
            <a class="btn btn-ghost" href="{{ route('game.show', $game->id) }}">العودة للعبة</a>
        </div>
    @else
        <div class="live-room-layout">
            <aside class="live-scoreboard card">
                <div class="live-side-title">اللاعبون</div>
                <div id="live-participants" class="live-participants"></div>
            </aside>

            <div class="live-play card">
                <div id="live-status" class="live-status">جار تحميل الغرفة...</div>
                <div id="live-question"></div>
                <button class="btn btn-primary" type="button" id="live-start">بدء اللعب</button>
            </div>
        </div>
    @endif
</section>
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
.live-room-shell {
    max-width: 1040px;
    margin: 0 auto;
    padding: 0 18px 36px;
}
.live-room-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 18px;
    margin-bottom: 18px;
}
.live-room-eyebrow {
    margin: 0 0 6px;
    color: var(--coral);
    font-weight: 900;
}
.live-room-head h1 {
    margin: 0 0 8px;
    font-size: 1.35rem;
    font-weight: 900;
}
.live-room-head p {
    margin: 0;
    color: var(--muted);
    font-weight: 700;
    line-height: 1.6;
}
.live-room-layout {
    display: grid;
    grid-template-columns: 280px minmax(0, 1fr);
    gap: 18px;
}
.live-side-title {
    font-weight: 900;
    margin-bottom: 12px;
}
.live-participants {
    display: grid;
    gap: 10px;
}
.live-player {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    padding: 12px;
    border: 1px solid var(--line);
    border-radius: 14px;
    background: var(--bg);
    font-weight: 800;
}
.live-player-score {
    color: var(--coral-deep);
}
.live-status {
    color: var(--muted);
    font-weight: 800;
    margin-bottom: 16px;
}
.live-question-number {
    color: var(--muted);
    font-weight: 900;
    margin-bottom: 10px;
}
.live-question-text {
    font-size: 1.15rem;
    font-weight: 900;
    line-height: 1.6;
    margin-bottom: 18px;
}
.live-options {
    display: grid;
    gap: 10px;
}
.live-option {
    background: var(--bg);
    border: 2px solid var(--line);
    border-radius: 14px;
    padding: 13px 18px;
    font-family: inherit;
    font-size: 1rem;
    font-weight: 800;
    cursor: pointer;
    text-align: right;
}
.live-option:hover:not(:disabled) {
    border-color: var(--coral);
    background: rgba(11,107,83,.06);
}
.live-option.selected {
    border-color: var(--coral);
    background: linear-gradient(135deg, rgba(11,107,83,.12), rgba(45,159,111,.08));
    color: var(--coral-deep);
}
.live-option:disabled {
    cursor: not-allowed;
    opacity: .6;
}
@media (max-width: 780px) {
    .live-room-head,
    .live-room-layout {
        grid-template-columns: 1fr;
    }
    .live-room-head {
        align-items: stretch;
        flex-direction: column;
    }
}
</style>
@endpush

@if($participant)
@push('scripts')
@vite('resources/js/live-room.js')
@endpush
@endif
