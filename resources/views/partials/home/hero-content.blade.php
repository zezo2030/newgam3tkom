@auth
    @php $u = auth()->user(); @endphp
    <span class="bn-badge"><span class="bn-badge-dot" aria-hidden="true"></span> أهلاً بعودتك</span>
    <h1 class="bn-hero-title" id="jx-hero-title">{{ $u->name }}،<br>الساحة جاهزة</h1>
    <p class="bn-hero-sub">تابع سلسلتك، اجمع المزيد من النقاط، وحافظ على مكانك في الصدارة. جولة واحدة تكفي لتبدأ.</p>

    <div class="bn-hero-actions">
        <a class="bn-btn bn-btn--primary bn-btn--lg" href="#paths">العب الآن</a>
        <a class="bn-btn bn-btn--outline bn-btn--lg" href="{{ route('profile') }}">ملفّي</a>
    </div>

    <dl class="bn-stat-strip" aria-label="ملخص تقدّمك">
        <div class="bn-stat">
            <dt>نقاطك</dt>
            <dd><span data-jx-count="{{ (int) $u->total_points }}">{{ number_format($u->total_points) }}</span></dd>
        </div>
        <div class="bn-stat">
            <dt>سلسلة الأيام</dt>
            <dd><span class="bn-fire" aria-hidden="true">🔥</span><span data-jx-count="{{ (int) $u->current_streak }}">{{ number_format($u->current_streak) }}</span></dd>
        </div>
        <div class="bn-stat">
            <dt>ألعابك</dt>
            <dd><span data-jx-count="{{ (int) $u->activities()->count() }}">{{ number_format($u->activities()->count()) }}</span></dd>
        </div>
    </dl>
@else
    <span class="bn-badge"><span class="bn-badge-dot" aria-hidden="true"></span> منصّة عربية تجمع العائلة</span>
    <h1 class="bn-hero-title" id="jx-hero-title">اجمعوا العائلة،<br>وابدأوا التحدّي</h1>
    <p class="bn-hero-sub">مسابقات عربية قصيرة وممتعة لكل الأعمار. اختر مسارك، نافس من تحب، واجمع النقاط معاً. مجاناً وبالكامل بالعربية.</p>

    <div class="bn-hero-actions">
        <a class="bn-btn bn-btn--primary bn-btn--lg" href="{{ route('signup') }}">ابدأ مجاناً</a>
        <a class="bn-btn bn-btn--outline bn-btn--lg" href="#paths">استكشف المسارات</a>
    </div>
@endauth
