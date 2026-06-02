{{-- Live activity feed partial. Expects: $recent (Collection of Activity models with user relation) --}}
<aside class="activity-feed" aria-label="النشاط الحي">
    <header class="activity-feed-header">
        <span class="activity-live-dot" aria-hidden="true"></span>
        <h2 class="activity-title">النشاط الحي</h2>
    </header>

    <div class="activity-list-inner">
        @forelse($recent as $activity)
            <div class="activity-item">
                <div class="activity-avatar" aria-hidden="true">
                    @if($activity->user?->avatar)
                        <img src="{{ $activity->user->avatar }}" alt="{{ $activity->user->name }}" />
                    @else
                        <span class="activity-init">{{ mb_substr($activity->user?->name ?? '؟', 0, 1) }}</span>
                    @endif
                </div>
                <div class="activity-body">
                    <p class="activity-text">
                        <strong>{{ $activity->user?->name ?? 'مستخدم' }}</strong>
                        أكمل
                        @if($activity->ref_label)
                            <em>{{ $activity->ref_label }}</em>
                        @else
                            لعبة
                        @endif
                    </p>
                    <time class="activity-time" datetime="{{ $activity->created_at?->toIso8601String() }}">
                        {{ $activity->created_at?->diffForHumans() }}
                    </time>
                </div>
            </div>
        @empty
            <p class="activity-empty">لا توجد أنشطة حديثة.</p>
        @endforelse
    </div>
</aside>
