<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Pagina nao encontrada - {{ config('app.name') }}</title>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-gray-100 text-gray-900 antialiased">
        <main class="mx-auto flex min-h-screen max-w-3xl flex-col justify-center px-6 py-12">
            <p class="text-sm font-medium text-gray-600">Erro 404</p>
            <h1 class="mt-3 text-3xl font-semibold text-gray-950">Pagina nao encontrada</h1>
            <p class="mt-4 text-base leading-7 text-gray-700">
                A pagina solicitada nao foi localizada.
            </p>
            <a href="{{ route('home') }}" class="mt-6 inline-flex w-fit text-sm font-medium text-gray-800 underline">
                Voltar para a Home
            </a>
        </main>
    </body>
</html>
