@php
    use App\Enums\EmailLanguage;
    use App\Enums\EmailLength;
    use App\Enums\EmailTone;

    /** @var array<string, string>|null $submitted */
    $submitted = $submitted ?? null;
    $inputClasses = 'border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm';
@endphp

<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            {{ __('Asystent e-maili') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-7xl space-y-6 sm:px-6 lg:px-8">
            @if (session('error'))
                <div class="rounded-md border border-red-200 bg-red-50 p-4 text-sm text-red-700" role="alert">
                    {{ session('error') }}
                </div>
            @endif

            <div class="grid gap-6 lg:grid-cols-2">
                {{-- Form --}}
                <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                    <h3 class="text-lg font-medium text-gray-900">Opisz swój e-mail</h3>
                    <p class="mt-1 text-sm text-gray-600">Podaj kilka szczegółów, a my przygotujemy gotową wiadomość.</p>

                    <form id="emailForm" method="POST" action="{{ route('emails.generate') }}"
                          x-data="{ loading: false }" @submit="loading = true" class="mt-6 space-y-6">
                        @csrf

                        <div>
                            <x-input-label for="recipient" value="Do kogo" />
                            <x-text-input id="recipient" name="recipient" type="text" class="mt-1 block w-full"
                                          :value="old('recipient', $submitted['recipient'] ?? '')"
                                          placeholder="np. Pan Jan Kowalski, dział obsługi klienta" required autofocus />
                            <x-input-error :messages="$errors->get('recipient')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="brief" value="Treść / co chcę przekazać" />
                            <textarea id="brief" name="brief" rows="5" required
                                      class="mt-1 block w-full {{ $inputClasses }}"
                                      placeholder="Opisz w kilku zdaniach, o co chodzi w wiadomości...">{{ old('brief', $submitted['brief'] ?? '') }}</textarea>
                            <x-input-error :messages="$errors->get('brief')" class="mt-2" />
                        </div>

                        <div class="grid gap-6 sm:grid-cols-3">
                            <div>
                                <x-input-label for="tone" value="Ton" />
                                <select id="tone" name="tone" class="mt-1 block w-full {{ $inputClasses }}">
                                    @foreach (EmailTone::options() as $value => $label)
                                        <option value="{{ $value }}" @selected(old('tone', $submitted['tone'] ?? EmailTone::Professional->value) === $value)>{{ $label }}</option>
                                    @endforeach
                                </select>
                                <x-input-error :messages="$errors->get('tone')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label for="length" value="Długość" />
                                <select id="length" name="length" class="mt-1 block w-full {{ $inputClasses }}">
                                    @foreach (EmailLength::options() as $value => $label)
                                        <option value="{{ $value }}" @selected(old('length', $submitted['length'] ?? EmailLength::Medium->value) === $value)>{{ $label }}</option>
                                    @endforeach
                                </select>
                                <x-input-error :messages="$errors->get('length')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label for="language" value="Język wyniku" />
                                <select id="language" name="language" class="mt-1 block w-full {{ $inputClasses }}">
                                    @foreach (EmailLanguage::options() as $value => $label)
                                        <option value="{{ $value }}" @selected(old('language', $submitted['language'] ?? EmailLanguage::Polish->value) === $value)>{{ $label }}</option>
                                    @endforeach
                                </select>
                                <x-input-error :messages="$errors->get('language')" class="mt-2" />
                            </div>
                        </div>

                        <div class="flex items-center gap-3">
                            <x-primary-button x-bind:disabled="loading">
                                <svg x-show="loading" x-cloak class="-ml-1 mr-2 h-4 w-4 animate-spin text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 0 1 8-8V0C5.373 0 0 5.373 0 12h4z"></path>
                                </svg>
                                <span x-show="!loading">{{ __('Wygeneruj e-mail') }}</span>
                                <span x-show="loading" x-cloak>{{ __('Generuję...') }}</span>
                            </x-primary-button>
                        </div>
                    </form>
                </div>

                {{-- Result --}}
                <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                    <h3 class="text-lg font-medium text-gray-900">Wynik</h3>

                    @isset($result)
                        @php
                            $fullEmail = "Temat: {$result->subject}\n\n{$result->body}";
                        @endphp

                        <div class="mt-6 space-y-6">
                            <div x-data="{ copied: false }">
                                <div class="flex items-center justify-between">
                                    <x-input-label value="Temat" />
                                    <button type="button"
                                            @click="navigator.clipboard.writeText(@js($result->subject)).then(() => { copied = true; setTimeout(() => copied = false, 2000) })"
                                            class="text-xs font-medium text-indigo-600 hover:text-indigo-500">
                                        <span x-show="!copied">Kopiuj</span>
                                        <span x-show="copied" x-cloak>Skopiowano!</span>
                                    </button>
                                </div>
                                <p class="mt-1 rounded-md bg-gray-50 p-3 text-sm font-medium text-gray-900">{{ $result->subject }}</p>
                            </div>

                            <div x-data="{ copied: false }">
                                <div class="flex items-center justify-between">
                                    <x-input-label value="Treść" />
                                    <button type="button"
                                            @click="navigator.clipboard.writeText(@js($result->body)).then(() => { copied = true; setTimeout(() => copied = false, 2000) })"
                                            class="text-xs font-medium text-indigo-600 hover:text-indigo-500">
                                        <span x-show="!copied">Kopiuj</span>
                                        <span x-show="copied" x-cloak>Skopiowano!</span>
                                    </button>
                                </div>
                                <div class="mt-1 whitespace-pre-line rounded-md bg-gray-50 p-3 text-sm leading-6 text-gray-800">{{ $result->body }}</div>
                            </div>

                            <div class="flex flex-wrap items-center gap-3 border-t border-gray-100 pt-4"
                                 x-data="{ copied: false }">
                                <button type="button"
                                        @click="navigator.clipboard.writeText(@js($fullEmail)).then(() => { copied = true; setTimeout(() => copied = false, 2000) })"
                                        class="inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-xs font-semibold uppercase tracking-widest text-gray-700 transition hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                                    <span x-show="!copied">Kopiuj całość</span>
                                    <span x-show="copied" x-cloak>Skopiowano!</span>
                                </button>

                                <x-secondary-button type="submit" form="emailForm">
                                    {{ __('Generuj ponownie') }}
                                </x-secondary-button>

                                <span class="text-xs text-gray-400">Model: {{ $result->model }}</span>
                            </div>
                        </div>
                    @else
                        <div class="mt-6 flex flex-col items-center justify-center rounded-md border-2 border-dashed border-gray-200 py-16 text-center">
                            <svg class="h-10 w-10 text-gray-300" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0-9.75 6-9.75-6" />
                            </svg>
                            <p class="mt-3 text-sm text-gray-500">Wypełnij formularz, aby wygenerować e-mail.</p>
                        </div>
                    @endisset
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
