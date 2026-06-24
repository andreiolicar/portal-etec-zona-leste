<x-app-layout>
    <x-slot name="header">
        <h1 class="text-xl font-semibold leading-tight text-gray-800">
            Painel do Aluno
        </h1>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <p class="text-base font-medium text-gray-900">
                    {{ auth()->user()->name }}
                </p>

                <p class="mt-3 text-sm leading-6 text-gray-700">
                    Seus dados acadêmicos e notas aparecerão em etapa posterior.
                </p>

                <form method="POST" action="{{ route('logout') }}" class="mt-6">
                    @csrf

                    <x-primary-button>
                        Sair
                    </x-primary-button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
