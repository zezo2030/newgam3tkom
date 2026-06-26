@extends('layouts.app')

@section('title', 'الرئيسية')

@section('content')

<div class="bn-home">

    <section class="bn-hero" aria-labelledby="jx-hero-title">
        <div class="bn-hero-layout">
            @include('partials.home.peek-card')
            <div class="bn-hero-copy">
                @include('partials.home.hero-content')
            </div>
        </div>
    </section>

    @include('partials.home.gather')
    @include('partials.home.paths-bento')
    @include('partials.home.cta')

</div>

@push('scripts')
<script>
(function () {
    var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var nodes = document.querySelectorAll('[data-jx-count]');
    if (nodes.length) {
        var fmt = new Intl.NumberFormat('ar-EG');
        function run(el) {
            var target = parseInt(el.getAttribute('data-jx-count'), 10) || 0;
            if (reduce || target <= 0) { el.textContent = fmt.format(target); return; }
            var dur = Math.min(1100, 350 + target * 4), start = null;
            function step(ts) {
                if (start === null) start = ts;
                var p = Math.min((ts - start) / dur, 1);
                var eased = 1 - Math.pow(1 - p, 4);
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
    }

    var home = document.querySelector('.bn-home');
    if (home && !reduce && 'IntersectionObserver' in window) {
        home.classList.add('js-reveal');
        var rio = new IntersectionObserver(function (entries) {
            entries.forEach(function (en) {
                if (en.isIntersecting) { en.target.classList.add('is-in'); rio.unobserve(en.target); }
            });
        }, { threshold: 0.1, rootMargin: '0px 0px -6% 0px' });
        Array.prototype.forEach.call(home.children, function (c) {
            var rect = c.getBoundingClientRect();
            if (rect.top < window.innerHeight * 0.92) c.classList.add('is-in');
            rio.observe(c);
        });
    }
})();
</script>
@endpush

@endsection
