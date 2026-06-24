<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>@yield('title', 'ETEC Zona Leste') - {{ config('app.name') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        <style>[x-cloak] { display: none !important; }</style>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-gray-100 font-sans text-gray-900 antialiased">
        <div class="flex min-h-screen flex-col">
            <header x-data="{ open: false }" class="border-b border-gray-200 bg-white">
                <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    <div class="flex min-h-16 items-center justify-between gap-4">
                        <a href="{{ route('home') }}" class="flex items-center gap-3">
                            <span class="flex h-10 w-10 items-center justify-center rounded-md bg-red-700 text-sm font-bold text-white">ET</span>
                            <span>
                                <span class="block text-base font-bold text-gray-950">ETEC Zona Leste</span>
                                <span class="block text-xs font-medium text-gray-500">Projeto acadêmico PW3</span>
                            </span>
                        </a>

                        <nav class="hidden items-center gap-6 text-sm font-semibold text-gray-700 md:flex">
                            <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'text-red-700' : 'hover:text-red-700' }}">Home</a>
                            <a href="{{ route('courses.index') }}" class="{{ request()->routeIs('courses.index') ? 'text-red-700' : 'hover:text-red-700' }}">Cursos</a>
                            <a href="{{ route('events.index') }}" class="{{ request()->routeIs('events.index') ? 'text-red-700' : 'hover:text-red-700' }}">Eventos</a>
                            <a href="{{ route('contact.create') }}" class="{{ request()->routeIs('contact.*') ? 'text-red-700' : 'hover:text-red-700' }}">Formulário</a>
                        </nav>

                        <div class="hidden items-center gap-3 md:flex">
                            @auth
                                <a href="{{ route('dashboard') }}" class="rounded-md bg-gray-900 px-4 py-2 text-sm font-semibold text-white transition hover:bg-gray-800">
                                    Painel
                                </a>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="rounded-md border border-gray-300 px-4 py-2 text-sm font-semibold text-gray-700 transition hover:bg-gray-50">
                                        Sair
                                    </button>
                                </form>
                            @else
                                <a href="{{ route('login') }}" class="rounded-md bg-red-700 px-4 py-2 text-sm font-semibold text-white transition hover:bg-red-800">
                                    Login
                                </a>
                            @endauth
                        </div>

                        <button type="button" class="inline-flex items-center justify-center rounded-md border border-gray-300 p-2 text-gray-700 md:hidden" @click="open = ! open" aria-label="Abrir menu">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path :class="{ 'hidden': open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                                <path :class="{ 'hidden': ! open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    <div x-show="open" x-cloak class="border-t border-gray-200 py-4 md:hidden">
                        <nav class="grid gap-2 text-sm font-semibold text-gray-700">
                            <a href="{{ route('home') }}" class="rounded-md px-3 py-2 hover:bg-gray-100">Home</a>
                            <a href="{{ route('courses.index') }}" class="rounded-md px-3 py-2 hover:bg-gray-100">Cursos</a>
                            <a href="{{ route('events.index') }}" class="rounded-md px-3 py-2 hover:bg-gray-100">Eventos</a>
                            <a href="{{ route('contact.create') }}" class="rounded-md px-3 py-2 hover:bg-gray-100">Formulário</a>
                        </nav>
                        <div class="mt-4 border-t border-gray-200 pt-4">
                            @auth
                                <a href="{{ route('dashboard') }}" class="block rounded-md bg-gray-900 px-4 py-2 text-center text-sm font-semibold text-white">Painel</a>
                                <form method="POST" action="{{ route('logout') }}" class="mt-2">
                                    @csrf
                                    <button type="submit" class="w-full rounded-md border border-gray-300 px-4 py-2 text-sm font-semibold text-gray-700">
                                        Sair
                                    </button>
                                </form>
                            @else
                                <a href="{{ route('login') }}" class="block rounded-md bg-red-700 px-4 py-2 text-center text-sm font-semibold text-white">Login</a>
                            @endauth
                        </div>
                    </div>
                </div>
            </header>

            <main class="flex-1">
                @yield('content')
            </main>

            <footer class="border-t border-gray-200 bg-gray-950 text-gray-200">
                <div class="mx-auto grid max-w-7xl gap-6 px-4 py-8 text-sm sm:px-6 md:grid-cols-3 lg:px-8">
                    <div>
                        <p class="font-semibold text-white">ETEC Zona Leste</p>
                        <p class="mt-2 text-gray-400">Portal institucional desenvolvido como projeto acadêmico da disciplina PW3.</p>
                    </div>
                    <div>
                        <p class="font-semibold text-white">Navegação</p>
                        <div class="mt-2 grid gap-1 text-gray-400">
                            <a href="{{ route('courses.index') }}" class="hover:text-white">Cursos</a>
                            <a href="{{ route('events.index') }}" class="hover:text-white">Eventos</a>
                            <a href="{{ route('contact.create') }}" class="hover:text-white">Formulário</a>
                        </div>
                    </div>
                    <div>
                        <p class="font-semibold text-white">Aviso</p>
                        <p class="mt-2 text-gray-400">Dados de cursos e eventos usados para demonstração acadêmica do sistema.</p>
                    </div>
                </div>
            </footer>
        </div>
    </body>
</html>
