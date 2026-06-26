<section class="bn-section bn-gather" aria-labelledby="jx-gather-title">
    <header class="bn-sec-head">
        <div>
            <h2 id="jx-gather-title">أبطال جمعتكم</h2>
            <p>المتصدّرون الآن، والنشاط الحيّ على الساحة.</p>
        </div>
        <a class="bn-link" href="{{ route('leaderboard') }}">كل الصدارة <span aria-hidden="true">←</span></a>
    </header>

    <div class="bn-bento-grid bn-bento-grid--gather">
        <div class="bn-bento-card bn-bento-card--panel">
            @if(empty($leaders) || count($leaders) === 0)
                <div class="bn-empty bn-empty--block">لا يوجد أبطال بعد. كن أوّل من يتصدّر القائمة.</div>
            @else
                <ol class="bn-leaders" aria-label="أفضل اللاعبين">
                    @foreach($leaders as $entry)
                        <li class="bn-leader bn-leader--{{ $entry['rank'] }}">
                            <span class="bn-leader-rank" aria-hidden="true">{{ $entry['rank'] }}</span>
                            <span class="bn-leader-pic" aria-hidden="true">{{ mb_substr($entry['name'], 0, 1) }}</span>
                            <span class="bn-leader-id">
                                <strong>{{ $entry['name'] }}</strong>
                                <span>{{ number_format($entry['total_points']) }} نقطة</span>
                            </span>
                            @if($entry['rank'] === 1)
                                <span class="bn-leader-crown" aria-hidden="true">👑</span>
                            @endif
                        </li>
                    @endforeach
                </ol>
            @endif
        </div>

        <div class="bn-bento-card bn-bento-card--panel bn-bento-card--feed">
            <div class="bn-feed-head">
                <span class="bn-live"><span class="bn-live-dot" aria-hidden="true"></span> نشاط حيّ</span>
            </div>
            <ul class="bn-acts">
                @forelse($recent as $activity)
                    <li class="bn-act">
                        <span class="bn-act-pic" aria-hidden="true">{{ mb_substr($activity->user?->name ?? 'م', 0, 1) }}</span>
                        <span class="bn-act-body">
                            <strong>{{ $activity->user?->name ?? 'مستخدم' }}</strong>
                            <span>أكمل {{ $activity->ref_label ?? 'لعبة' }}</span>
                        </span>
                        <time class="bn-act-time" datetime="{{ $activity->created_at?->toIso8601String() }}">{{ $activity->created_at?->diffForHumans() }}</time>
                    </li>
                @empty
                    <li class="bn-empty">لا توجد أنشطة بعد. أوّل تحدٍّ تلعبه سيظهر هنا.</li>
                @endforelse
            </ul>
        </div>
    </div>
</section>
