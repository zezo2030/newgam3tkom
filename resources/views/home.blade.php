@extends('layouts.app')

@section('title', 'الرئيسية')

@section('content')

<div class="home-floor">

    {{-- ═══════════════════ HERO (light & airy) ═══════════════════ --}}
    <section class="jx-hero" aria-labelledby="jx-hero-title">
        <span class="jx-hero-glow" aria-hidden="true"></span>

            <div class="jx-hero-copy">
                @auth
                    @php $u = auth()->user(); @endphp
                    <span class="jx-badge"><span class="jx-badge-dot" aria-hidden="true"></span> أهلاً بعودتك</span>
                    <h1 class="jx-hero-title" id="jx-hero-title">{{ $u->name }}،<br>الساحة جاهزة</h1>
                    <p class="jx-hero-sub">تابع سلسلتك، اجمع المزيد من النقاط، وحافظ على مكانك في الصدارة. جولة واحدة تكفي لتبدأ.</p>

                    <div class="jx-hero-actions">
                        <a class="jx-btn jx-btn--primary jx-btn--lg" href="#paths">العب الآن</a>
                        <a class="jx-btn jx-btn--soft jx-btn--lg" href="{{ route('profile') }}">ملفّي</a>
                    </div>

                    <dl class="jx-stat-strip" aria-label="ملخص تقدّمك">
                        <div class="jx-stat jx-stat--gold">
                            <dt>نقاطك</dt>
                            <dd><span data-jx-count="{{ (int) $u->total_points }}">{{ number_format($u->total_points) }}</span></dd>
                        </div>
                        <div class="jx-stat">
                            <dt>سلسلة الأيام</dt>
                            <dd><span class="jx-fire" aria-hidden="true">🔥</span><span data-jx-count="{{ (int) $u->current_streak }}">{{ number_format($u->current_streak) }}</span></dd>
                        </div>
                        <div class="jx-stat">
                            <dt>ألعابك</dt>
                            <dd><span data-jx-count="{{ (int) $u->activities()->count() }}">{{ number_format($u->activities()->count()) }}</span></dd>
                        </div>
                    </dl>
                @else
                    <span class="jx-badge"><span class="jx-badge-dot" aria-hidden="true"></span> منصّة عربية تجمع العائلة</span>
                    <h1 class="jx-hero-title" id="jx-hero-title">اجمعوا العائلة،<br>وابدأوا التحدّي</h1>
                    <p class="jx-hero-sub">مسابقات عربية قصيرة وممتعة لكل الأعمار. اختر مسارك، نافس من تحب، واجمع النقاط معاً. مجاناً وبالكامل بالعربية.</p>

                    <div class="jx-hero-actions">
                        <a class="jx-btn jx-btn--primary jx-btn--lg" href="{{ route('signup') }}">ابدأ مجاناً</a>
                        <a class="jx-btn jx-btn--soft jx-btn--lg" href="#paths">استكشف المسارات</a>
                    </div>
                @endauth
            </div>

            {{-- Atmospheric peek at a real round. Decorative, not a control. --}}
            <div class="jx-peek" aria-hidden="true">
                <div class="jx-peek-card">
                    <div class="jx-peek-top">
                        <span class="jx-peek-step">سؤال ٣ من ١٠</span>
                        <span class="jx-peek-timer">⏱ ٠:١٢</span>
                    </div>
                    <p class="jx-peek-q">ما عاصمة المملكة العربية السعودية؟</p>
                    <div class="jx-peek-opts">
                        <span class="jx-peek-opt">جدة</span>
                        <span class="jx-peek-opt is-right">الرياض</span>
                        <span class="jx-peek-opt">مكة المكرمة</span>
                        <span class="jx-peek-opt">الدمام</span>
                    </div>
                </div>
                <span class="jx-peek-pop">🔥 +٢٥ نقطة</span>
            </div>
        </section>

    {{-- ═══════════════════ PATHS ═══════════════════ --}}
    <section class="jx-section" id="paths" aria-labelledby="jx-paths-title">
        <header class="jx-sec-head">
            <div>
                <h2 id="jx-paths-title">اختر ساحتك</h2>
                <p>الصق مسارك على اللوحة وابدأ اللعب.</p>
            </div>
        </header>

        @if($paths->isEmpty())
            <div class="jx-empty jx-empty--block">لا توجد مسارات بعد. عُد قريباً، الساحة قيد التجهيز.</div>
        @else
            <div class="sk-board">
                @foreach($paths as $path)
                    @php
                        if (\App\Support\IslamicPalette::usesIslamicColors($path)) {
                            [$edgeA, $edgeB] = [\App\Support\IslamicPalette::HERO_A, \App\Support\IslamicPalette::HERO_B];
                        } else {
                            $edgeA = $path->brand_color_a;
                            $edgeB = $path->brand_color_b ?? $path->brand_color_a;
                        }
                    @endphp
                    <a class="sk-note" href="{{ route('path.show', $path->slug) }}"
                       @if($edgeA) style="--edge:{{ $edgeA }};--edge2:{{ $edgeB }}" @endif
                       aria-label="{{ $path->label }}">
                        <span class="sk-tape" aria-hidden="true"></span>
                        <span class="sk-emo" aria-hidden="true">{{ $path->emoji }}</span>
                        <span class="sk-name">{{ $path->label }}</span>
                        <span class="sk-go">استكشف <span aria-hidden="true">←</span></span>
                    </a>
                @endforeach
            </div>
        @endif
    </section>

    {{-- ═══════════════════ THE GATHERING: LEADERS + LIVE ═══════════════════ --}}
    <section class="jx-section jx-gather" aria-labelledby="jx-gather-title">
        <header class="jx-sec-head">
                <div>
                    <h2 id="jx-gather-title">أبطال جمعتكم</h2>
                    <p>المتصدّرون الآن، والنشاط الحيّ على الساحة.</p>
                </div>
                <a class="jx-link" href="{{ route('leaderboard') }}">كل الصدارة <span aria-hidden="true">←</span></a>
            </header>

            <div class="jx-gather-grid">

                {{-- Top players --}}
                <div class="jx-board">
                    @if(empty($leaders) || count($leaders) === 0)
                        <div class="jx-empty jx-empty--block">لا يوجد أبطال بعد. كن أوّل من يتصدّر القائمة.</div>
                    @else
                        <ol class="jx-leaders" aria-label="أفضل اللاعبين">
                            @foreach($leaders as $entry)
                                <li class="jx-leader jx-leader--{{ $entry['rank'] }}">
                                    <span class="jx-leader-rank" aria-hidden="true">{{ $entry['rank'] }}</span>
                                    <span class="jx-leader-pic" aria-hidden="true">{{ mb_substr($entry['name'], 0, 1) }}</span>
                                    <span class="jx-leader-id">
                                        <strong>{{ $entry['name'] }}</strong>
                                        <span>{{ number_format($entry['total_points']) }} نقطة</span>
                                    </span>
                                    @if($entry['rank'] === 1)
                                        <span class="jx-leader-crown" aria-hidden="true">👑</span>
                                    @endif
                                </li>
                            @endforeach
                        </ol>
                    @endif
                </div>

                {{-- Live activity --}}
                <div class="jx-feed">
                    <div class="jx-feed-head">
                        <span class="jx-live"><span class="jx-live-dot" aria-hidden="true"></span> نشاط حيّ</span>
                    </div>
                    <ul class="jx-acts">
                        @forelse($recent as $activity)
                            <li class="jx-act">
                                <span class="jx-act-pic" aria-hidden="true">{{ mb_substr($activity->user?->name ?? 'م', 0, 1) }}</span>
                                <span class="jx-act-body">
                                    <strong>{{ $activity->user?->name ?? 'مستخدم' }}</strong>
                                    <span>أكمل {{ $activity->ref_label ?? 'لعبة' }}</span>
                                </span>
                                <time class="jx-act-time" datetime="{{ $activity->created_at?->toIso8601String() }}">{{ $activity->created_at?->diffForHumans() }}</time>
                            </li>
                        @empty
                            <li class="jx-empty">لا توجد أنشطة بعد. أوّل تحدٍّ تلعبه سيظهر هنا.</li>
                        @endforelse
                    </ul>
                </div>

            </div>
        </section>

    {{-- ═══════════════════ FINAL CTA ═══════════════════ --}}
    <section class="jx-cta">
        <span class="jx-cta-glow" aria-hidden="true"></span>
        <div class="jx-cta-copy">
            <h2>{{ auth()->check() ? 'جولة جديدة بانتظارك' : 'جاهزون للتحدّي؟' }}</h2>
            <p>{{ auth()->check() ? 'اختر مسارًا والعب جولة سريعة الآن.' : 'أنشئ حسابك المجاني، وابدأ أوّل تحدٍّ خلال دقيقة.' }}</p>
        </div>
        <a class="jx-btn jx-btn--light jx-btn--lg" href="{{ auth()->check() ? '#paths' : route('signup') }}">
            {{ auth()->check() ? 'العب الآن' : 'ابدأ مجاناً' }}
        </a>
    </section>

</div>

@push('scripts')
<script>
(function () {
    var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var nodes = document.querySelectorAll('[data-jx-count]');
    if (!nodes.length) return;
    var fmt = new Intl.NumberFormat('ar-EG');

    function run(el) {
        var target = parseInt(el.getAttribute('data-jx-count'), 10) || 0;
        if (reduce || target <= 0) { el.textContent = fmt.format(target); return; }
        var dur = Math.min(1100, 350 + target * 4), start = null;
        function step(ts) {
            if (start === null) start = ts;
            var p = Math.min((ts - start) / dur, 1);
            var eased = 1 - Math.pow(1 - p, 4); // ease-out-quart
            el.textContent = fmt.format(Math.round(target * eased));
            if (p < 1) requestAnimationFrame(step);
        }
        requestAnimationFrame(step);
    }

    if ('IntersectionObserver' in window) {
        var io = new IntersectionObserver(function (entries) {
            entries.forEach(function (en) {
                if (en.isIntersecting) { run(en.target); io.unobserve(en.target); }
            });
        }, { threshold: 0.4 });
        nodes.forEach(function (n) { io.observe(n); });
    } else {
        nodes.forEach(run);
    }
})();

// Scroll-reveal entrance for home sections (reduced-motion safe, JS-gated)
(function () {
    var floor = document.querySelector('.home-floor');
    if (!floor) return;
    var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (reduce || !('IntersectionObserver' in window)) return;
    floor.classList.add('js-reveal');
    var rio = new IntersectionObserver(function (entries) {
        entries.forEach(function (en) {
            if (en.isIntersecting) { en.target.classList.add('is-in'); rio.unobserve(en.target); }
        });
    }, { threshold: 0.12, rootMargin: '0px 0px -8% 0px' });
    Array.prototype.forEach.call(floor.children, function (c) { rio.observe(c); });
})();
</script>
@endpush

@endsection
