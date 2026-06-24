@extends('layouts.public')

@section('title', 'Cursos')

@section('content')
    <section class="bg-white">
        <div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
            <p class="text-sm font-bold uppercase tracking-normal text-red-700">Cursos</p>
            <h1 class="mt-3 text-3xl font-bold text-gray-950">Cursos ativos</h1>
            <p class="mt-4 max-w-2xl text-sm leading-6 text-gray-700">
                Lista demonstrativa dos cursos cadastrados como ativos no banco de dados do projeto acadêmico.
            </p>

            <div class="mt-8 grid gap-5 md:grid-cols-2 lg:grid-cols-3">
                @forelse ($courses as $course)
                    <article class="rounded-lg border border-gray-200 bg-gray-50 p-6">
                        <h2 class="text-lg font-semibold text-gray-950">{{ $course->name }}</h2>
                        <p class="mt-3 text-sm leading-6 text-gray-700">{{ $course->description }}</p>
                    </article>
                @empty
                    <div class="rounded-lg border border-gray-200 bg-gray-50 p-6 text-sm text-gray-700 md:col-span-2 lg:col-span-3">
                        Nenhum curso ativo foi cadastrado.
                    </div>
                @endforelse
            </div>
        </div>
    </section>
@endsection
