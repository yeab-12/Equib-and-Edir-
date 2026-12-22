<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ __('Equb & Idir Manager') }}</title>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-gradient-to-b from-indigo-50 to-white font-sans text-gray-900 antialiased">
        <div class="mx-auto flex min-h-screen w-full max-w-3xl flex-col px-6 py-8 sm:px-8">
            <div class="flex justify-end gap-4 text-sm">
                @foreach (config('app.supported_locales') as $code => $name)
                    <a href="{{ route('language.switch', $code) }}"
                       class="@class([
                           'font-semibold text-indigo-600' => app()->getLocale() === $code,
                           'text-gray-500 hover:text-gray-700' => app()->getLocale() !== $code,
                       ])">
                        {{ __($name) }}
                    </a>
                @endforeach
            </div>

            <main class="flex flex-1 items-center justify-center py-12">
                <div class="w-full rounded-3xl bg-white p-8 text-center shadow-xl ring-1 ring-gray-100 sm:p-12">
                    <h1 class="text-3xl font-bold tracking-tight text-gray-900 sm:text-5xl">
                        {{ __('Equb & Idir Manager') }}
                    </h1>

                    <p class="mt-4 text-lg text-gray-600 sm:text-xl">
                        {{ __('Manage your Equb and Idir easily') }}
                    </p>

                    <div class="mt-10 flex flex-col gap-4 sm:flex-row sm:justify-center">
                        <a href="{{ route('login') }}"
                           class="inline-flex w-full items-center justify-center rounded-xl bg-indigo-600 px-6 py-4 text-lg font-semibold text-white shadow-sm transition hover:bg-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-600 focus:ring-offset-2 sm:w-auto">
                            {{ __('Login') }}
                        </a>

                        <a href="{{ route('register') }}"
                           class="inline-flex w-full items-center justify-center rounded-xl border border-gray-300 bg-white px-6 py-4 text-lg font-semibold text-gray-700 shadow-sm transition hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-600 focus:ring-offset-2 sm:w-auto">
                            {{ __('Register') }}
                        </a>
                    </div>
                </div>
            </main>
        </div>
    </body>
</html>
