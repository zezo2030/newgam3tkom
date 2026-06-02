@extends('layouts.app')

@section('title', 'لوحة الصدارة')

@section('content')
@php
    $topThree = $leaders->take(3);
    $rest = $leaders->skip(3);
    $myEntry = auth()->check()
        ? $leaders->firstWhere('user_id', auth()->id())
        : null;
    $maxPoints = max($leaders->max('total_points') ?? 0, 1);
@endphp

<div class="lb2">

    {{-- Banner --}}
    <section class="lb2-banner" aria-labelledby="lb2-title">
        <div class="lb2-banner-inner">
            <div class="lb2-banner-copy">
                <p class="lb2-eyebrow">🏆 مسابقة جمعتكم</p>
                <h1 id="lb2-title" class="lb2-title">لوحة الصدارة</h1>
                <p class="lb2-desc">تنافس مع العائلة والأصدقاء — كل نقطة تقرّبك من القمة</p>
            </div>
            <div class="lb2-banner-chips" role="list">
                <div class="lb2-chip" role="listitem">
                    <span class="lb2-chip-num">{{ number_format($leaders->count()) }}</span>
                    <span class="lb2-chip-lbl">لاعب نشط</span>
                </div>
                <div class="lb2-chip" role="listitem">
                    <span class="lb2-chip-num">{{ number_format($leaders->sum('total_points')) }}</span>
                    <span class="lb2-chip-lbl">نقطة</span>
                </div>
                @if($myEntry)
                    <div class="lb2-chip lb2-chip--accent" role="listitem">
                        <span class="lb2-chip-num">#{{ $myEntry['rank'] }}</span>
                        <span class="lb2-chip-lbl">ترتيبك</span>
                    </div>
                @endif
            </div>
        </div>
        <div class="lb2-banner-pattern" aria-hidden="true"></div>
    </section>

    {{-- Champions --}}
    @if($topThree->isNotEmpty())
        <section class="lb2-champions" aria-label="أبطال الصدارة">
            @foreach($topThree as $entry)
                <article class="lb2-champ lb2-champ--{{ $entry['rank'] }}"
                         aria-label="المرتبة {{ $entry['rank'] }}: {{ $entry['name'] }}">
                    <div class="lb2-champ-rank" aria-hidden="true">
                        @if($entry['rank'] === 1) 01
                        @elseif($entry['rank'] === 2) 02
                        @else 03
                        @endif
                    </div>
                    <div class="lb2-champ-body">
                        <div class="lb2-champ-avatar">
                            @if($entry['avatar'])
                                <img src="{{ $entry['avatar'] }}" alt="{{ $entry['name'] }}" />
                            @else
                                <span>{{ mb_substr($entry['name'], 0, 1) }}</span>
                            @endif
                        </div>
                        <div class="lb2-champ-info">
                            <span class="lb2-champ-label">
                                @if($entry['rank'] === 1) 👑 البطل
                                @elseif($entry['rank'] === 2) 🥈 الوصيف
                                @else 🥉 المركز الثالث
                                @endif
                            </span>
                            <h2 class="lb2-champ-name">{{ $entry['name'] }}</h2>
                            <p class="lb2-champ-score">{{ number_format($entry['total_points']) }} <span>نقطة</span></p>
                        </div>
                    </div>
                    <div class="lb2-champ-bar" aria-hidden="true">
                        <span style="width: {{ min(100, ($entry['total_points'] / $maxPoints) * 100) }}%"></span>
                    </div>
                </article>
            @endforeach
        </section>
    @endif

    {{-- Table --}}
    <section class="lb2-board" aria-labelledby="lb2-board-title">
        <header class="lb2-board-head">
            <h2 id="lb2-board-title">جدول الترتيب</h2>
            <span class="lb2-board-meta">{{ $leaders->count() }} لاعب</span>
        </header>

        @if($leaders->isEmpty())
            @include('partials.leaderboard-table', [
                'leaders' => collect(),
                'myUserId' => auth()->id(),
                'maxPoints' => $maxPoints,
                'variant' => 'v2',
            ])
        @elseif($rest->isNotEmpty())
            @include('partials.leaderboard-table', [
                'leaders' => $rest,
                'myUserId' => auth()->id(),
                'maxPoints' => $maxPoints,
                'variant' => 'v2',
            ])
        @else
            <p class="lb2-board-note">جميع اللاعبين في قائمة الأبطال ✨</p>
        @endif
    </section>

    {{-- Activity --}}
    <section class="lb2-feed" aria-labelledby="lb2-feed-title">
        <header class="lb2-feed-head">
            <span class="lb2-feed-dot" aria-hidden="true"></span>
            <h2 id="lb2-feed-title">آخر النشاط</h2>
        </header>
        <div class="lb2-feed-track">
            @forelse($recent as $activity)
                <article class="lb2-feed-card">
                    <div class="lb2-feed-avatar" aria-hidden="true">
                        @if($activity->user?->avatar)
                            <img src="{{ $activity->user->avatar }}" alt="" />
                        @else
                            <span>{{ mb_substr($activity->user?->name ?? '؟', 0, 1) }}</span>
                        @endif
                    </div>
                    <div class="lb2-feed-body">
                        <p><strong>{{ $activity->user?->name ?? 'مستخدم' }}</strong> أكمل {{ $activity->ref_label ?? 'لعبة' }}</p>
                        <time datetime="{{ $activity->created_at?->toIso8601String() }}">{{ $activity->created_at?->diffForHumans() }}</time>
                    </div>
                </article>
            @empty
                <p class="lb2-feed-empty">لا توجد أنشطة حديثة — كن أول من يلعب!</p>
            @endforelse
        </div>
    </section>

</div>
@endsection

@push('styles')
<style>
/* ══════════════════════════════════════
   Leaderboard v2 — Arena Scoreboard
   ══════════════════════════════════════ */
.lb2 {
    max-width: 960px;
    margin: 0 auto;
    padding: 0 18px 64px;
}

/* ── Banner ── */
.lb2-banner {
    position: relative;
    margin: 0 -18px 28px;
    padding: 36px 28px 32px;
    background: linear-gradient(135deg, #042D24 0%, #0a3d2e 45%, #0B6B53 100%);
    border-radius: 0 0 28px 28px;
    overflow: hidden;
    color: #f0eeff;
}
.lb2-banner-pattern {
    position: absolute;
    inset: 0;
    background:
        radial-gradient(circle at 85% 20%, rgba(255, 209, 59, 0.18) 0%, transparent 40%),
        radial-gradient(circle at 10% 80%, rgba(11, 107, 83, 0.12) 0%, transparent 35%),
        repeating-linear-gradient(
            -45deg,
            transparent,
            transparent 18px,
            rgba(255, 255, 255, 0.025) 18px,
            rgba(255, 255, 255, 0.025) 19px
        );
    pointer-events: none;
}
.lb2-banner-inner {
    position: relative;
    z-index: 1;
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    gap: 24px;
    flex-wrap: wrap;
}
.lb2-eyebrow {
    margin: 0 0 8px;
    font-size: 0.82rem;
    font-weight: 800;
    opacity: 0.75;
    letter-spacing: 0.02em;
}
.lb2-title {
    margin: 0 0 8px;
    font-size: clamp(1.8rem, 4.5vw, 2.6rem);
    font-weight: 900;
    letter-spacing: -0.03em;
    line-height: 1.1;
}
.lb2-desc {
    margin: 0;
    font-size: 0.92rem;
    opacity: 0.7;
    max-width: 380px;
    line-height: 1.55;
}
.lb2-banner-chips {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
}
.lb2-chip {
    display: flex;
    flex-direction: column;
    align-items: center;
    padding: 12px 20px;
    background: rgba(255, 255, 255, 0.1);
    border: 1px solid rgba(255, 255, 255, 0.15);
    border-radius: 16px;
    backdrop-filter: blur(8px);
    min-width: 80px;
}
.lb2-chip--accent {
    background: rgba(255, 209, 59, 0.15);
    border-color: rgba(255, 209, 59, 0.35);
}
.lb2-chip-num {
    font-size: 1.4rem;
    font-weight: 900;
    line-height: 1;
}
.lb2-chip--accent .lb2-chip-num { color: #ffd13b; }
.lb2-chip-lbl {
    font-size: 0.7rem;
    font-weight: 700;
    opacity: 0.65;
    margin-top: 4px;
}

/* ── Champions grid ── */
.lb2-champions {
    display: grid;
    grid-template-columns: 1fr 240px;
    grid-template-rows: auto auto;
    gap: 12px;
    margin-bottom: 28px;
}
.lb2-champ {
    position: relative;
    border-radius: 20px;
    overflow: hidden;
    background: #fff;
    border: 1px solid var(--line);
    box-shadow: 0 8px 28px rgba(48, 55, 120, 0.08);
    transition: transform 0.2s, box-shadow 0.2s;
}
.lb2-champ:hover {
    transform: translateY(-3px);
    box-shadow: 0 14px 36px rgba(48, 55, 120, 0.12);
}
.lb2-champ--1 {
    grid-row: 1 / 3;
    border-color: rgba(255, 209, 59, 0.5);
    background: linear-gradient(160deg, #fffdf5 0%, #fff 60%);
}
.lb2-champ--2 { border-color: rgba(167, 170, 189, 0.45); }
.lb2-champ--3 { border-color: rgba(216, 139, 56, 0.4); }

.lb2-champ-rank {
    position: absolute;
    top: 12px;
    inset-inline-start: 16px;
    font-size: 2.8rem;
    font-weight: 900;
    line-height: 1;
    opacity: 0.07;
    pointer-events: none;
    letter-spacing: -0.04em;
}
.lb2-champ--1 .lb2-champ-rank { font-size: 4.5rem; opacity: 0.06; color: #ff9e13; }

.lb2-champ-body {
    display: flex;
    align-items: center;
    gap: 16px;
    padding: 20px 20px 14px;
}
.lb2-champ--1 .lb2-champ-body {
    flex-direction: column;
    text-align: center;
    padding: 32px 24px 18px;
    gap: 14px;
}
.lb2-champ-avatar {
    width: 52px;
    height: 52px;
    border-radius: 50%;
    overflow: hidden;
    background: var(--coral-grad);
    display: grid;
    place-items: center;
    flex-shrink: 0;
    box-shadow: 0 6px 18px rgba(11, 107, 83, 0.22);
}
.lb2-champ--1 .lb2-champ-avatar {
    width: 80px;
    height: 80px;
    box-shadow: 0 8px 24px rgba(255, 158, 19, 0.28);
}
.lb2-champ-avatar img { width: 100%; height: 100%; object-fit: cover; }
.lb2-champ-avatar > span { font-size: 1.3rem; font-weight: 900; color: #fff; }
.lb2-champ--1 .lb2-champ-avatar > span { font-size: 2rem; }

.lb2-champ-info { min-width: 0; }
.lb2-champ-label {
    display: block;
    font-size: 0.72rem;
    font-weight: 800;
    color: var(--muted);
    margin-bottom: 4px;
}
.lb2-champ-name {
    margin: 0 0 4px;
    font-size: 0.95rem;
    font-weight: 900;
    color: var(--ink);
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}
.lb2-champ--1 .lb2-champ-name { font-size: 1.15rem; }
.lb2-champ-score {
    margin: 0;
    font-size: 1.05rem;
    font-weight: 900;
    color: #0B6B53;
}
.lb2-champ--1 .lb2-champ-score { font-size: 1.35rem; }
.lb2-champ-score span {
    font-size: 0.72rem;
    font-weight: 700;
    color: var(--muted);
}

.lb2-champ-bar {
    height: 4px;
    background: #f0f2fa;
}
.lb2-champ-bar span {
    display: block;
    height: 100%;
    border-radius: 0 2px 2px 0;
    transition: width 0.6s ease;
}
.lb2-champ--1 .lb2-champ-bar span { background: linear-gradient(90deg, #ffd13b, #ff9e13); }
.lb2-champ--2 .lb2-champ-bar span { background: linear-gradient(90deg, #c8cad8, #a7aabd); }
.lb2-champ--3 .lb2-champ-bar span { background: linear-gradient(90deg, #e8a84e, #d88b38); }

/* ── Board / table ── */
.lb2-board {
    background: #fff;
    border: 1px solid var(--line);
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 8px 28px rgba(48, 55, 120, 0.06);
    margin-bottom: 28px;
}
.lb2-board-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 16px 22px;
    background: #f8f9ff;
    border-bottom: 1px solid var(--line);
}
.lb2-board-head h2 {
    margin: 0;
    font-size: 0.95rem;
    font-weight: 900;
}
.lb2-board-meta {
    font-size: 0.75rem;
    font-weight: 800;
    color: var(--muted);
}
.lb2-board-note {
    padding: 28px;
    text-align: center;
    color: var(--muted);
    font-weight: 700;
    font-size: 0.9rem;
    margin: 0;
}

/* Table partial overrides (v2) */
.lb2 .leaderboard-table { display: block; }

.lb2 .lb-table-head,
.lb2 .lb-row {
    display: grid;
    grid-template-columns: 52px 1fr 100px 1fr;
    align-items: center;
    gap: 12px;
    padding: 0 22px;
}
.lb2 .lb-table-head {
    height: 40px;
    font-size: 0.72rem;
    font-weight: 800;
    color: var(--muted);
    text-transform: uppercase;
    letter-spacing: 0.04em;
    border-bottom: 1px solid var(--line);
}
.lb2 .lb-row {
    height: 58px;
    border-bottom: 1px solid #f0f2fa;
    transition: background 0.12s;
}
.lb2 .lb-row:last-child { border-bottom: none; }
.lb2 .lb-row:hover { background: #fafbff; }
.lb2 .lb-row--you {
    background: linear-gradient(90deg, rgba(11, 107, 83, 0.05), rgba(45, 159, 111, 0.03));
    border-inline-start: 3px solid #0B6B53;
    padding-inline-start: 19px;
}

.lb2 .lb-rank {
    width: 36px;
    height: 36px;
    border-radius: 10px;
    display: grid;
    place-items: center;
    font-size: 0.85rem;
    font-weight: 900;
    background: #f0f2fa;
    color: var(--muted);
}
.lb2 .lb-row--you .lb-rank {
    background: #0B6B53;
    color: #fff;
}

.lb2 .lb-player-cell {
    display: flex;
    align-items: center;
    gap: 12px;
    min-width: 0;
}
.lb2 .lb-avatar {
    width: 38px;
    height: 38px;
    border-radius: 12px;
    overflow: hidden;
    background: linear-gradient(135deg, var(--cyan), var(--blue));
    display: grid;
    place-items: center;
    flex-shrink: 0;
}
.lb2 .lb-avatar img { width: 100%; height: 100%; object-fit: cover; }
.lb2 .lb-avatar-init { font-size: 0.9rem; font-weight: 900; color: #fff; }

.lb2 .lb-name {
    font-weight: 800;
    font-size: 0.88rem;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}
.lb2 .lb-you-tag {
    display: block;
    font-size: 0.65rem;
    font-weight: 800;
    color: #0B6B53;
    margin-top: 1px;
}

.lb2 .lb-points {
    font-weight: 900;
    font-size: 0.9rem;
    color: var(--ink);
    text-align: center;
}

.lb2 .lb-bar-cell { min-width: 0; }
.lb2 .lb-bar {
    height: 6px;
    background: #eef1fa;
    border-radius: 999px;
    overflow: hidden;
}
.lb2 .lb-bar span {
    display: block;
    height: 100%;
    border-radius: 999px;
    background: linear-gradient(90deg, #2d9f6f, #0B6B53);
    transition: width 0.5s ease;
}
.lb2 .lb-row--you .lb-bar span {
    background: linear-gradient(90deg, #0B6B53, #2d9f6f);
}

.lb2 .lb-empty {
    padding: 48px 24px;
    text-align: center;
}
.lb2 .lb-empty-icon { font-size: 2.5rem; margin-bottom: 10px; opacity: 0.5; }
.lb2 .lb-empty p { margin: 0 0 16px; color: var(--muted); font-size: 0.92rem; }
.lb2 .lb-empty-cta {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 11px 20px;
    border-radius: 12px;
    background: var(--coral-grad);
    color: #fff;
    font-weight: 800;
    font-size: 0.88rem;
    text-decoration: none;
}

/* ── Activity feed (horizontal) ── */
.lb2-feed {
    background: #fff;
    border: 1px solid var(--line);
    border-radius: 20px;
    padding: 18px 0 18px 18px;
    box-shadow: 0 8px 28px rgba(48, 55, 120, 0.06);
}
.lb2-feed-head {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 0 6px 14px;
}
.lb2-feed-head h2 {
    margin: 0;
    font-size: 0.92rem;
    font-weight: 900;
}
.lb2-feed-dot {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: #19c76f;
    animation: lb2-blink 1.8s infinite;
}
@keyframes lb2-blink {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.3; }
}
.lb2-feed-track {
    display: flex;
    gap: 12px;
    overflow-x: auto;
    padding-bottom: 4px;
    scroll-snap-type: x mandatory;
    -webkit-overflow-scrolling: touch;
}
.lb2-feed-track::-webkit-scrollbar { height: 4px; }
.lb2-feed-track::-webkit-scrollbar-thumb { background: var(--line); border-radius: 4px; }

.lb2-feed-card {
    flex: 0 0 220px;
    scroll-snap-align: start;
    display: flex;
    gap: 10px;
    padding: 14px;
    background: #f8f9ff;
    border: 1px solid var(--line);
    border-radius: 14px;
    transition: border-color 0.15s;
}
.lb2-feed-card:hover { border-color: rgba(111, 53, 255, 0.25); }
.lb2-feed-avatar {
    width: 36px;
    height: 36px;
    border-radius: 10px;
    overflow: hidden;
    background: linear-gradient(135deg, var(--cyan), var(--blue));
    display: grid;
    place-items: center;
    flex-shrink: 0;
}
.lb2-feed-avatar img { width: 100%; height: 100%; object-fit: cover; }
.lb2-feed-avatar > span { font-size: 0.85rem; font-weight: 900; color: #fff; }
.lb2-feed-body { min-width: 0; }
.lb2-feed-body p {
    margin: 0 0 3px;
    font-size: 0.8rem;
    line-height: 1.4;
    font-weight: 600;
}
.lb2-feed-body strong { font-weight: 900; }
.lb2-feed-body time {
    font-size: 0.68rem;
    color: var(--muted);
    font-weight: 700;
}
.lb2-feed-empty {
    padding: 12px 6px;
    margin: 0;
    color: var(--muted);
    font-size: 0.88rem;
    font-weight: 700;
}

/* ── Responsive ── */
@media (max-width: 680px) {
    .lb2-banner { padding: 28px 20px 24px; border-radius: 0 0 22px 22px; }
    .lb2-banner-inner { flex-direction: column; align-items: flex-start; }
    .lb2-champions {
        grid-template-columns: 1fr;
        grid-template-rows: auto;
    }
    .lb2-champ--1 { grid-row: auto; }
    .lb2 .lb-table-head { display: none; }
    .lb2 .lb-row {
        grid-template-columns: 40px 1fr auto;
        grid-template-rows: auto auto;
        height: auto;
        padding: 14px 16px;
        gap: 8px 10px;
    }
    .lb2 .lb-bar-cell {
        grid-column: 2 / 4;
    }
    .lb2 .lb-points { text-align: end; }
    .lb2-feed-card { flex: 0 0 190px; }
}
</style>
@endpush
