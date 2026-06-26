<section class="bn-section" id="paths" aria-labelledby="jx-paths-title">
    <header class="bn-sec-head">
        <div>
            <h2 id="jx-paths-title">اختر ساحتك</h2>
            <p>مسارات متنوّعة في شبكة بسيطة — اختر وابدأ اللعب.</p>
        </div>
    </header>

    @if($paths->isEmpty())
        <div class="bn-empty bn-empty--block">لا توجد مسارات بعد. عُد قريباً، الساحة قيد التجهيز.</div>
    @else
        <div class="bn-bento-grid bn-bento-grid--paths">
            @foreach($paths as $i => $path)
                @php
                    if (\App\Support\IslamicPalette::usesIslamicColors($path)) {
                        [$edgeA, $edgeB] = [\App\Support\IslamicPalette::HERO_A, \App\Support\IslamicPalette::HERO_B];
                    } else {
                        $edgeA = $path->brand_color_a;
                        $edgeB = $path->brand_color_b ?? $path->brand_color_a;
                    }
                    $spanClass = match(true) {
                        $i === 0 && $paths->count() > 2 => 'bn-bento-card--wide',
                        $i === 1 && $paths->count() > 4 => 'bn-bento-card--tall',
                        default => '',
                    };
                @endphp
                <a class="bn-bento-card bn-bento-card--path {{ $spanClass }}"
                   href="{{ route('path.show', $path->slug) }}"
                   @if($edgeA) style="--bn-accent:{{ $edgeA }};--bn-accent-2:{{ $edgeB }}" @endif
                   aria-label="{{ $path->label }}">
                    @php $iconPath = public_path('img/paths/' . $path->slug . '.png'); @endphp
                    @if(file_exists($iconPath))
                        <span class="bn-bento-icon bn-bento-icon--img" aria-hidden="true">
                            <img src="{{ asset('img/paths/' . $path->slug . '.png') }}" alt="{{ $path->label }}" width="56" height="56" loading="lazy">
                        </span>
                    @else
                        <span class="bn-bento-icon" aria-hidden="true">{{ $path->emoji }}</span>
                    @endif
                    <span class="bn-bento-body">
                        <strong class="bn-bento-title">{{ $path->label }}</strong>
                        <span class="bn-bento-meta">استكشف المسار</span>
                    </span>
                    <span class="bn-bento-arrow" aria-hidden="true">←</span>
                </a>
            @endforeach
        </div>
    @endif
</section>
