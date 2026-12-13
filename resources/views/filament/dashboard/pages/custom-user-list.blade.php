<x-filament-panels::page>
    <div class="mb-6 rounded-xl border border-gray-200 bg-white p-4 shadow-sm dark:border-white/10 dark:bg-gray-900 sm:p-5">
        <div class="mb-4 flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-base font-semibold text-gray-950 dark:text-white">
                    Filtros de usuarios
                </h2>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    Selecciona una categoría y afina el listado.
                </p>
            </div>

            <span class="inline-flex w-fit items-center gap-2 rounded-full bg-amber-50 px-3 py-1.5 text-sm font-medium text-amber-700 ring-1 ring-amber-600/10 dark:bg-amber-400/10 dark:text-amber-300 dark:ring-amber-400/20">
                <x-filament::icon
                    icon="heroicon-m-users"
                    class="h-4 w-4"
                />
                {{ number_format($this->getFilteredUserCount()) }} resultados
            </span>
        </div>

        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            <label class="grid w-fit max-w-full gap-2">
                <span class="text-sm font-medium text-gray-700 dark:text-gray-200">
                    Mostrar listado
                </span>
                <x-filament::input.wrapper class="w-fit max-w-full [&>.fi-input-wrp-content-ctn]:flex-none">
                    <select
                        wire:model.live="filterType"
                        class="fi-select-input w-auto max-w-full text-gray-950 dark:text-white dark:[color-scheme:dark]"
                    >
                        @foreach ($this->getFilterTypes() as $value => $label)
                            <option value="{{ $value }}" class="text-gray-950 dark:bg-gray-900 dark:text-white">
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </x-filament::input.wrapper>
            </label>

            @if ($filterType !== 'todos')
                <label class="grid w-fit max-w-full gap-2">
                    <span class="text-sm font-medium text-gray-700 dark:text-gray-200">
                        {{ $filterType === 'guardia' ? 'Día de guardia' : 'Rol del usuario' }}
                    </span>
                    <x-filament::input.wrapper class="w-fit max-w-full [&>.fi-input-wrp-content-ctn]:flex-none">
                        <select
                            wire:model.live="filterValue"
                            class="fi-select-input w-auto max-w-full text-gray-950 dark:text-white dark:[color-scheme:dark]"
                        >
                            <option value="" class="text-gray-950 dark:bg-gray-900 dark:text-white">
                                {{ $filterType === 'guardia' ? 'Selecciona un día' : 'Selecciona un rol' }}
                            </option>
                            @foreach ($this->getFilterValueOptions() as $value => $label)
                                <option value="{{ $value }}" class="text-gray-950 dark:bg-gray-900 dark:text-white">
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                    </x-filament::input.wrapper>
                </label>
            @endif

            @if ($filterType !== 'todos')
                <div class="flex items-end sm:col-span-2 lg:col-span-1">
                    <x-filament::button
                        type="button"
                        color="gray"
                        outlined
                        wire:click="resetFilters"
                        class="w-full"
                    >
                        <x-filament::icon
                            icon="heroicon-m-arrow-path"
                            class="h-4 w-4"
                        />
                        Limpiar filtros
                    </x-filament::button>
                </div>
            @endif
        </div>
    </div>

    {{ $this->table }}
</x-filament-panels::page>