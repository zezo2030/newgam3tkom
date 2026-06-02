{{-- Leaderboard table partial. Expects: $leaders, optional $myUserId, $maxPoints, $variant --}}
@php $isV2 = ($variant ?? '') === 'v2'; @endphp

<div class="leaderboard-table" role="region" aria-label="ترتيب اللاعبين">

    @if($isV2 && $leaders->isNotEmpty())
        <div class="lb-table-head" aria-hidden="true">
            <span>#</span>
            <span>اللاعب</span>
            <span>النقاط</span>
            <span>التقدّم</span>
        </div>
    @endif

    @forelse($leaders as $entry)
        @php
            $isYou = isset($myUserId) && $entry['user_id'] === $myUserId;
            $pct = isset($maxPoints) && $maxPoints > 0
                ? min(100, ($entry['total_points'] / $maxPoints) * 100)
                : 0;
        @endphp

        @if($isV2)
            <div class="lb-row {{ $isYou ? 'lb-row--you' : '' }}"
                 aria-label="المرتبة {{ $entry['rank'] }}: {{ $entry['name'] }}">
                <span class="lb-rank" aria-hidden="true">{{ $entry['rank'] }}</span>
                <div class="lb-player-cell">
                    <div class="lb-avatar" aria-hidden="true">
                        @if($entry['avatar'])
                            <img src="{{ $entry['avatar'] }}" alt="{{ $entry['name'] }}" />
                        @else
                            <span class="lb-avatar-init">{{ mb_substr($entry['name'], 0, 1) }}</span>
                        @endif
                    </div>
                    <div>
                        <span class="lb-name">{{ $entry['name'] }}</span>
                        @if($isYou)<span class="lb-you-tag">أنت</span>@endif
                    </div>
                </div>
                <span class="lb-points" aria-label="{{ number_format($entry['total_points']) }} نقطة">
                    {{ number_format($entry['total_points']) }}
                </span>
                <div class="lb-bar-cell" aria-hidden="true">
                    <div class="lb-bar"><span style="width:{{ $pct }}%"></span></div>
                </div>
            </div>
        @else
            <div class="lb-row {{ $isYou ? 'lb-row--you' : '' }}"
                 aria-label="المرتبة {{ $entry['rank'] }}: {{ $entry['name'] }}">
                <span class="lb-rank {{ $entry['rank'] <= 3 ? 'lb-rank--medal' : '' }}" aria-hidden="true">
                    @if($entry['rank'] === 1) 🥇
                    @elseif($entry['rank'] === 2) 🥈
                    @elseif($entry['rank'] === 3) 🥉
                    @else {{ $entry['rank'] }}
                    @endif
                </span>
                <div class="lb-avatar" aria-hidden="true">
                    @if($entry['avatar'])
                        <img src="{{ $entry['avatar'] }}" alt="{{ $entry['name'] }}" />
                    @else
                        <span class="lb-avatar-init">{{ mb_substr($entry['name'], 0, 1) }}</span>
                    @endif
                </div>
                <div class="lb-player">
                    <span class="lb-name">{{ $entry['name'] }}</span>
                    @if($isYou)<span class="lb-you-tag">أنت</span>@endif
                </div>
                <span class="lb-points" aria-label="{{ number_format($entry['total_points']) }} نقطة">
                    <span class="lb-points-icon" aria-hidden="true">✦</span>
                    {{ number_format($entry['total_points']) }}
                </span>
            </div>
        @endif
    @empty
        <div class="lb-empty">
            <div class="lb-empty-icon" aria-hidden="true">🏅</div>
            <p>لا يوجد لاعبون بعد.<br>كن أول من يصعد للصدارة!</p>
            <a class="lb-empty-cta" href="{{ route('home') }}">
                <span>ابدأ اللعب</span>
                <span aria-hidden="true">←</span>
            </a>
        </div>
    @endforelse
</div>
