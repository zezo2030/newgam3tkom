<section class="bn-cta">
    <div class="bn-cta-inner">
        <h2>{{ auth()->check() ? 'جولة جديدة بانتظارك' : 'جاهزون للتحدّي؟' }}</h2>
        <p>{{ auth()->check() ? 'اختر مسارًا والعب جولة سريعة الآن.' : 'أنشئ حسابك المجاني، وابدأ أوّل تحدٍّ خلال دقيقة.' }}</p>
        <div class="bn-cta-actions">
            <a class="bn-btn bn-btn--primary bn-btn--lg" href="{{ auth()->check() ? '#paths' : route('signup') }}">
                {{ auth()->check() ? 'العب الآن' : 'ابدأ مجاناً' }}
            </a>
            @guest
                <a class="bn-btn bn-btn--outline bn-btn--lg bn-btn--on-dark" href="{{ route('login') }}">تسجيل الدخول</a>
            @endguest
        </div>
    </div>
</section>
