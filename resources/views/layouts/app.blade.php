<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'جمعتكم') | جمعتكم — مسابقات وتحديات</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body>
    <div class="site">
        {{-- Sticky top navigation bar --}}
        @include('partials.topbar')

        {{-- Page content --}}
        <main id="main-content" role="main">
            @yield('content')
        </main>

        {{-- Optional live-activity sidebar/widget --}}
        @stack('widgets')
    </div>

    @stack('scripts')
</body>
</html>
