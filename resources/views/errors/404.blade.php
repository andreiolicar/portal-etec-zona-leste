@extends('layouts.public')

@section('title', 'Página não encontrada')

@section('content')
    <section class="bg-white">
        <div class="mx-auto flex min-h-[60vh] max-w-3xl flex-col justify-center px-4 py-16 sm:px-6 lg:px-8">
            <p class="text-sm font-bold uppercase tracking-normal text-red-700">Erro 404</p>
            <h1 class="mt-3 text-3xl font-bold text-gray-950">Página não encontrada</h1>
            <p class="mt-4 text-base leading-7 text-gray-700">
                A página solicitada não foi localizada. Nenhuma informação interna foi exposta.
            </p>
            <a href="{{ route('home') }}" class="mt-6 inline-flex w-fit rounded-md bg-red-700 px-5 py-3 text-sm font-semibold text-white transition hover:bg-red-800">
                Voltar para a Home
            </a>
        </div>
    </section>
@endsection
