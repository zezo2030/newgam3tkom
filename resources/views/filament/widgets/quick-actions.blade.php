<x-filament-widgets::widget>
    <x-filament::section heading="إجراءات سريعة" icon="heroicon-o-bolt">
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-3">
            @foreach ($this->getActions() as $action)
                <a href="{{ $action['url'] }}"
                   class="group flex items-start gap-3 rounded-2xl bg-white p-4 ring-1 ring-gray-200 transition duration-200 hover:-translate-y-0.5 hover:shadow-md dark:bg-gray-900 dark:ring-gray-800">
                    <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-xl ring-1 {{ $action['color'] }}">
                        <x-filament::icon :icon="$action['icon']" class="h-5 w-5" />
                    </span>
                    <span class="min-w-0">
                        <span class="block text-sm font-black text-gray-950 dark:text-white">{{ $action['label'] }}</span>
                        <span class="mt-0.5 block text-xs font-semibold text-gray-500 dark:text-gray-400">{{ $action['description'] }}</span>
                    </span>
                </a>
            @endforeach
        </div>
    </x-filament::section>
</x-filament-widgets::widget>
