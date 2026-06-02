<x-filament-widgets::widget>
    <div class="jk-welcome relative overflow-hidden rounded-2xl border border-primary-200/60 bg-gradient-to-l from-primary-600 via-primary-700 to-indigo-800 p-6 text-white shadow-lg dark:border-primary-500/20 sm:p-8">
        <div class="pointer-events-none absolute -end-8 -top-8 h-40 w-40 rounded-full bg-white/10 blur-2xl" aria-hidden="true"></div>
        <div class="pointer-events-none absolute -bottom-10 start-10 h-32 w-32 rounded-full bg-cyan-400/20 blur-2xl" aria-hidden="true"></div>

        <div class="relative flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
            <div class="min-w-0">
                <p class="text-sm font-bold text-white/75">{{ $this->getGreeting() }} 👋</p>
                <h2 class="mt-1 text-2xl font-black tracking-tight sm:text-3xl">{{ $this->getUserName() }}</h2>
                <p class="mt-2 max-w-xl text-sm leading-relaxed text-white/80">
                    مرحباً بك في لوحة تحكم <strong class="font-black text-white">جمعتكم</strong>.
                    تابع المحتوى، راقب النشاط، وأدر المنصة من مكان واحد.
                </p>
            </div>

            <div class="flex shrink-0 flex-wrap gap-3">
                <a href="{{ url('/') }}"
                   target="_blank"
                   class="inline-flex items-center gap-2 rounded-xl bg-white/15 px-4 py-2.5 text-sm font-bold text-white ring-1 ring-white/25 transition hover:bg-white/25">
                    <x-filament::icon icon="heroicon-o-arrow-top-right-on-square" class="h-4 w-4" />
                    زيارة الموقع
                </a>
                <a href="{{ \App\Filament\Resources\GameResource::getUrl('create') }}"
                   class="inline-flex items-center gap-2 rounded-xl bg-white px-4 py-2.5 text-sm font-black text-primary-700 shadow-sm transition hover:bg-primary-50">
                    <x-filament::icon icon="heroicon-o-plus" class="h-4 w-4" />
                    لعبة جديدة
                </a>
            </div>
        </div>
    </div>
</x-filament-widgets::widget>
