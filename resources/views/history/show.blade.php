<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                {{ __('Szczegóły e-maila') }}
            </h2>
            <a href="{{ route('history.index') }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-500">&larr; Wróć do historii</a>
        </div>
    </x-slot>

    @php
        $fullEmail = "Temat: {$generation->generated_subject}\n\n{$generation->generated_body}";
    @endphp

    <div class="py-12">
        <div class="mx-auto max-w-3xl space-y-6 sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <dl class="grid grid-cols-2 gap-4 text-sm sm:grid-cols-4">
                    <div>
                        <dt class="text-gray-500">Data</dt>
                        <dd class="mt-1 font-medium text-gray-900">{{ $generation->created_at->format('Y-m-d H:i') }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Ton</dt>
                        <dd class="mt-1 font-medium text-gray-900">{{ $generation->tone->label() }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Długość</dt>
                        <dd class="mt-1 font-medium text-gray-900">{{ $generation->length->label() }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Model</dt>
                        <dd class="mt-1 font-medium text-gray-900">{{ $generation->model }}</dd>
                    </div>
                </dl>

                <div class="mt-6 border-t border-gray-100 pt-6">
                    <h3 class="text-sm text-gray-500">Do kogo</h3>
                    <p class="mt-1 font-medium text-gray-900">{{ $generation->recipient }}</p>
                </div>

                <div class="mt-4">
                    <h3 class="text-sm text-gray-500">Co chcę przekazać</h3>
                    <p class="mt-1 whitespace-pre-line text-gray-800">{{ $generation->brief }}</p>
                </div>
            </div>

            <div class="bg-white p-6 shadow-sm sm:rounded-lg" x-data="{ copied: false }">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-medium text-gray-900">Wygenerowany e-mail</h3>
                    <button type="button"
                            @click="navigator.clipboard.writeText(@js($fullEmail)).then(() => { copied = true; setTimeout(() => copied = false, 2000) })"
                            class="inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-xs font-semibold uppercase tracking-widest text-gray-700 transition hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                        <span x-show="!copied">Kopiuj całość</span>
                        <span x-show="copied" x-cloak>Skopiowano!</span>
                    </button>
                </div>

                <div class="mt-4">
                    <h4 class="text-sm text-gray-500">Temat</h4>
                    <p class="mt-1 rounded-md bg-gray-50 p-3 text-sm font-medium text-gray-900">{{ $generation->generated_subject }}</p>
                </div>

                <div class="mt-4">
                    <h4 class="text-sm text-gray-500">Treść</h4>
                    <div class="mt-1 whitespace-pre-line rounded-md bg-gray-50 p-3 text-sm leading-6 text-gray-800">{{ $generation->generated_body }}</div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
