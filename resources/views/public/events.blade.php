@extends('layouts.public')

@section('title', 'Eventos')

@section('content')
    <section class="bg-white">
        <div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
            <p class="text-sm font-bold uppercase tracking-normal text-red-700">Eventos</p>
            <h1 class="mt-3 text-3xl font-bold text-gray-950">Eventos publicados</h1>
            <p class="mt-4 max-w-2xl text-sm leading-6 text-gray-700">
                Eventos demonstrativos publicados no sistema, ordenados por data.
            </p>

            <div class="mt-8 space-y-5">
                @forelse ($events as $event)
                    <article class="rounded-lg border border-gray-200 bg-gray-50 p-6">
                        <div class="flex flex-col gap-4 md:flex-row md:items-start md:justify-between">
                            <div>
                                <h2 class="text-lg font-semibold text-gray-950">{{ $event->title }}</h2>
                                <p class="mt-3 text-sm leading-6 text-gray-700">{{ $event->description }}</p>
                            </div>
                            <div class="shrink-0 rounded-md bg-white px-4 py-3 text-sm text-gray-700">
                                <p class="font-semibold text-gray-950">{{ $event->starts_at->format('d/m/Y') }}</p>
                                <p>{{ $event->starts_at->format('H:i') }}@if ($event->ends_at) - {{ $event->ends_at->format('H:i') }}@endif</p>
                            </div>
                        </div>
                        <p class="mt-4 text-sm font-medium text-gray-600">Local: {{ $event->location }}</p>
                    </article>
                @empty
                    <div class="rounded-lg border border-gray-200 bg-gray-50 p-6 text-sm text-gray-700">
                        Nenhum evento publicado no momento.
                    </div>
                @endforelse
            </div>
        </div>
    </section>
@endsection
