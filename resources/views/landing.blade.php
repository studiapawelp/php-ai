<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'AI Mail Assistant') }} — pisz lepsze e-maile z pomocą AI</title>
        <meta name="description" content="AI Mail Assistant pomaga w kilka sekund napisać profesjonalne, dopasowane e-maile. Wybierz ton i długość, a sztuczna inteligencja zrobi resztę.">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased bg-gray-100">
        <header class="bg-white shadow-sm">
            <nav class="mx-auto flex max-w-7xl items-center justify-between px-6 py-4 lg:px-8" aria-label="Główna nawigacja">
                <a href="{{ route('landing') }}" class="flex items-center gap-3 font-semibold text-gray-800">
                    <x-application-logo class="h-9 w-9 fill-current text-gray-700" />
                    <span class="text-lg">AI Mail Assistant</span>
                </a>

                <div class="hidden items-center gap-8 md:flex">
                    <a href="#funkcje" class="text-sm font-medium text-gray-600 transition hover:text-gray-900">Funkcje</a>
                    <a href="#jak-to-dziala" class="text-sm font-medium text-gray-600 transition hover:text-gray-900">Jak to działa</a>
                </div>

                <div class="flex items-center gap-4">
                    @auth
                        <a href="{{ route('dashboard') }}" class="inline-flex items-center rounded-md border border-transparent bg-gray-800 px-4 py-2 text-xs font-semibold uppercase tracking-widest text-white transition hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                            Przejdź do panelu
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="hidden text-sm font-medium text-gray-600 transition hover:text-gray-900 sm:inline">
                            Zaloguj się
                        </a>
                        <a href="{{ route('register') }}" class="inline-flex items-center rounded-md border border-transparent bg-gray-800 px-4 py-2 text-xs font-semibold uppercase tracking-widest text-white transition hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                            Zarejestruj się
                        </a>
                    @endauth
                </div>
            </nav>
        </header>

        <main>
            {{-- Hero --}}
            <section class="bg-white">
                <div class="mx-auto max-w-7xl px-6 py-24 text-center lg:px-8 sm:py-32">
                    <div class="mx-auto max-w-3xl">
                        <span class="inline-flex items-center gap-2 rounded-full bg-indigo-50 px-4 py-1 text-sm font-medium text-indigo-700">
                            <span class="h-2 w-2 rounded-full bg-indigo-500"></span>
                            Twój asystent do pisania e-maili
                        </span>
                        <h1 class="mt-6 text-4xl font-bold tracking-tight text-gray-900 sm:text-6xl">
                            Pisz lepsze e-maile w kilka sekund
                        </h1>
                        <p class="mt-6 text-lg leading-8 text-gray-600">
                            Opisz, co chcesz przekazać, wybierz ton i długość — a sztuczna inteligencja przygotuje
                            dopracowaną treść wraz z tematem. Koniec z patrzeniem na pustą stronę.
                        </p>
                        <div class="mt-10 flex flex-col items-center justify-center gap-4 sm:flex-row">
                            <a href="{{ route('register') }}" class="inline-flex w-full items-center justify-center rounded-md border border-transparent bg-gray-800 px-8 py-3 text-sm font-semibold uppercase tracking-widest text-white transition hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 sm:w-auto">
                                Zacznij za darmo
                            </a>
                            <a href="#jak-to-dziala" class="inline-flex w-full items-center justify-center rounded-md border border-gray-300 bg-white px-8 py-3 text-sm font-semibold uppercase tracking-widest text-gray-700 transition hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 sm:w-auto">
                                Zobacz, jak to działa
                            </a>
                        </div>
                        <p class="mt-4 text-sm text-gray-500">Bez karty kredytowej. Konto założysz w 30 sekund.</p>
                    </div>
                </div>
            </section>

            {{-- Funkcje --}}
            <section id="funkcje" class="mx-auto max-w-7xl px-6 py-20 lg:px-8">
                <div class="mx-auto max-w-2xl text-center">
                    <h2 class="text-3xl font-bold tracking-tight text-gray-900">Wszystko, czego potrzebujesz</h2>
                    <p class="mt-4 text-lg text-gray-600">Proste narzędzie, które oszczędza czas i podnosi jakość Twojej korespondencji.</p>
                </div>

                <div class="mt-16 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                    @php
                        $features = [
                            [
                                'title' => 'Dopasowany ton',
                                'desc' => 'Profesjonalny, przyjazny, formalny, perswazyjny — wybierz styl pasujący do odbiorcy.',
                                'path' => 'M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z',
                            ],
                            [
                                'title' => 'Kontrola długości',
                                'desc' => 'Krótka notatka czy rozbudowana wiadomość? Ty decydujesz, ile treści ma powstać.',
                                'path' => 'M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5',
                            ],
                            [
                                'title' => 'Temat i treść',
                                'desc' => 'Otrzymujesz gotowy temat oraz pełną treść e-maila, gotowe do skopiowania.',
                                'path' => 'M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0-9.75 6-9.75-6',
                            ],
                            [
                                'title' => 'Historia generacji',
                                'desc' => 'Wracaj do wcześniej utworzonych wiadomości i korzystaj z nich ponownie.',
                                'path' => 'M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z',
                            ],
                        ];
                    @endphp

                    @foreach ($features as $feature)
                        <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                            <div class="inline-flex h-12 w-12 items-center justify-center rounded-lg bg-gray-100 text-gray-700">
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="{{ $feature['path'] }}" />
                                </svg>
                            </div>
                            <h3 class="mt-5 text-lg font-semibold text-gray-900">{{ $feature['title'] }}</h3>
                            <p class="mt-2 text-sm leading-6 text-gray-600">{{ $feature['desc'] }}</p>
                        </div>
                    @endforeach
                </div>
            </section>

            {{-- Jak to działa --}}
            <section id="jak-to-dziala" class="bg-white py-20">
                <div class="mx-auto max-w-7xl px-6 lg:px-8">
                    <div class="mx-auto max-w-2xl text-center">
                        <h2 class="text-3xl font-bold tracking-tight text-gray-900">Jak to działa</h2>
                        <p class="mt-4 text-lg text-gray-600">Trzy proste kroki do gotowego e-maila.</p>
                    </div>

                    <div class="mt-16 grid gap-6 md:grid-cols-3">
                        @php
                            $steps = [
                                ['no' => '1', 'title' => 'Opisz wiadomość', 'desc' => 'Wpisz, do kogo piszesz i co chcesz przekazać. Wystarczy kilka zdań.'],
                                ['no' => '2', 'title' => 'Wybierz styl', 'desc' => 'Ustaw ton, długość i język wyniku, aby dopasować e-mail do sytuacji.'],
                                ['no' => '3', 'title' => 'Skopiuj i wyślij', 'desc' => 'Otrzymasz temat i treść. Skopiuj jednym kliknięciem lub wygeneruj ponownie.'],
                            ];
                        @endphp

                        @foreach ($steps as $step)
                            <div class="bg-gray-50 p-8 shadow-sm sm:rounded-lg">
                                <div class="flex h-12 w-12 items-center justify-center rounded-full bg-gray-800 text-lg font-bold text-white">
                                    {{ $step['no'] }}
                                </div>
                                <h3 class="mt-6 text-lg font-semibold text-gray-900">{{ $step['title'] }}</h3>
                                <p class="mt-2 text-sm leading-6 text-gray-600">{{ $step['desc'] }}</p>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-16 text-center">
                        <a href="{{ route('register') }}" class="inline-flex items-center justify-center rounded-md border border-transparent bg-gray-800 px-8 py-3 text-sm font-semibold uppercase tracking-widest text-white transition hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                            Zacznij za darmo
                        </a>
                    </div>
                </div>
            </section>
        </main>

        <footer class="border-t border-gray-200 bg-white">
            <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-4 px-6 py-10 sm:flex-row lg:px-8">
                <div class="flex items-center gap-3 font-semibold text-gray-800">
                    <x-application-logo class="h-7 w-7 fill-current text-gray-700" />
                    AI Mail Assistant
                </div>
                <p class="text-sm text-gray-500">&copy; {{ date('Y') }} AI Mail Assistant. Wszelkie prawa zastrzeżone.</p>
            </div>
        </footer>
    </body>
</html>
