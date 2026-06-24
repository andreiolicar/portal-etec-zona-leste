@extends('layouts.public')

@section('title', 'Home')

@section('content')
    <section class="bg-white">
        <div class="mx-auto grid max-w-7xl gap-10 px-4 py-16 sm:px-6 lg:grid-cols-[1.1fr_0.9fr] lg:px-8 lg:py-20">
            <div>
                <p class="text-sm font-bold uppercase tracking-normal text-red-700">Portal ETEC Zona Leste</p>
                <h1 class="mt-4 max-w-3xl text-4xl font-bold tracking-normal text-gray-950 sm:text-5xl">
                    Informação institucional e acompanhamento acadêmico em um só portal
                </h1>
                <p class="mt-6 max-w-2xl text-lg leading-8 text-gray-700">
                    Projeto acadêmico em Laravel para organizar páginas públicas, autenticação e consulta de notas por conceitos. O conteúdo desta versão é demonstrativo e preparado para evolução em etapas.
                </p>
                <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                    <a href="{{ route('courses.index') }}" class="inline-flex items-center justify-center rounded-md bg-red-700 px-5 py-3 text-sm font-semibold text-white transition hover:bg-red-800">
                        Conhecer cursos
                    </a>
                    <a href="{{ route('contact.create') }}" class="inline-flex items-center justify-center rounded-md border border-gray-300 px-5 py-3 text-sm font-semibold text-gray-800 transition hover:bg-gray-50">
                        Enviar mensagem
                    </a>
                </div>
            </div>

            <div class="rounded-lg border border-gray-200 bg-gray-50 p-6">
                <h2 class="text-lg font-semibold text-gray-950">Resumo da instituição</h2>
                <p class="mt-4 text-sm leading-7 text-gray-700">
                    A ETEC Zona Leste é representada neste projeto por uma interface institucional para consulta de cursos, eventos demonstrativos e área autenticada de acompanhamento acadêmico.
                </p>
                <div class="mt-6 grid gap-3">
                    <a href="{{ route('events.index') }}" class="rounded-md border border-gray-200 bg-white p-4 text-sm font-semibold text-gray-800 hover:border-red-200">Ver eventos publicados</a>
                    <a href="{{ route('login') }}" class="rounded-md border border-gray-200 bg-white p-4 text-sm font-semibold text-gray-800 hover:border-red-200">Acessar área do aluno</a>
                </div>
            </div>
        </div>
    </section>

    <section class="border-y border-gray-200 bg-gray-100">
        <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
            <div class="grid gap-5 md:grid-cols-3">
                <article class="rounded-lg bg-white p-6 shadow-sm">
                    <h2 class="text-lg font-semibold text-gray-950">Cursos</h2>
                    <p class="mt-3 text-sm leading-6 text-gray-700">Consulte cursos ativos cadastrados no sistema para uso acadêmico e demonstração local.</p>
                    <a href="{{ route('courses.index') }}" class="mt-5 inline-flex text-sm font-semibold text-red-700 hover:text-red-800">Ver cursos</a>
                </article>
                <article class="rounded-lg bg-white p-6 shadow-sm">
                    <h2 class="text-lg font-semibold text-gray-950">Eventos</h2>
                    <p class="mt-3 text-sm leading-6 text-gray-700">Veja eventos publicados e organizados por data, sem exibir registros internos não publicados.</p>
                    <a href="{{ route('events.index') }}" class="mt-5 inline-flex text-sm font-semibold text-red-700 hover:text-red-800">Ver eventos</a>
                </article>
                <article class="rounded-lg bg-white p-6 shadow-sm">
                    <h2 class="text-lg font-semibold text-gray-950">Área do aluno</h2>
                    <p class="mt-3 text-sm leading-6 text-gray-700">Alunos autenticados consultam seus próprios dados, turma, curso e conceitos bimestrais.</p>
                    <a href="{{ route('login') }}" class="mt-5 inline-flex text-sm font-semibold text-red-700 hover:text-red-800">Acessar login</a>
                </article>
            </div>
        </div>
    </section>

    <section class="bg-white">
        <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
            <div class="max-w-3xl">
                <h2 class="text-2xl font-bold text-gray-950">Conceitos de notas</h2>
                <p class="mt-3 text-sm leading-6 text-gray-700">
                    O portal usa conceitos bimestrais, sem notas numéricas, preservando as regras acadêmicas definidas no projeto.
                </p>
            </div>
            <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($concepts as $concept)
                    <div class="rounded-lg border border-gray-200 p-5">
                        <p class="text-2xl font-bold text-red-700">{{ $concept->value }}</p>
                        <p class="mt-2 text-sm font-semibold text-gray-950">{{ $concept->label() }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
