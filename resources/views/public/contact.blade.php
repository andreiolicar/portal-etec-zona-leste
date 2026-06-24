@extends('layouts.public')

@section('title', 'Formulário')

@section('content')
    <section class="bg-white">
        <div class="mx-auto grid max-w-7xl gap-8 px-4 py-14 sm:px-6 lg:grid-cols-[0.8fr_1.2fr] lg:px-8">
            <div>
                <p class="text-sm font-bold uppercase tracking-normal text-red-700">Formulário</p>
                <h1 class="mt-3 text-3xl font-bold text-gray-950">Contato e interesse</h1>
                <p class="mt-4 text-sm leading-6 text-gray-700">
                    Envie uma mensagem para registro no sistema. Este projeto não envia e-mail nem usa serviços externos.
                </p>
            </div>

            <form method="POST" action="{{ route('contact.store') }}" class="rounded-lg border border-gray-200 bg-gray-50 p-6">
                @csrf

                @if (session('success'))
                    <div class="mb-6 rounded-md border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="grid gap-5">
                    <div>
                        <x-input-label for="name" value="Nome" />
                        <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name')" required />
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>
                    <div>
                        <x-input-label for="email" value="E-mail" />
                        <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email')" required />
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>
                    <div>
                        <x-input-label for="subject" value="Assunto" />
                        <x-text-input id="subject" name="subject" type="text" class="mt-1 block w-full" :value="old('subject')" required />
                        <x-input-error :messages="$errors->get('subject')" class="mt-2" />
                    </div>
                    <div>
                        <x-input-label for="message" value="Mensagem" />
                        <textarea id="message" name="message" rows="6" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>{{ old('message') }}</textarea>
                        <x-input-error :messages="$errors->get('message')" class="mt-2" />
                    </div>
                </div>

                <button type="submit" class="mt-6 inline-flex items-center justify-center rounded-md bg-red-700 px-5 py-3 text-sm font-semibold text-white transition hover:bg-red-800">
                    Enviar mensagem
                </button>
            </form>
        </div>
    </section>
@endsection
