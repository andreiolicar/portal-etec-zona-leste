<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <h1 class="text-xl font-semibold leading-tight text-gray-800">
                Painel do Professor
            </h1>
            <a href="{{ route('professor.students.create') }}" class="inline-flex items-center justify-center rounded-md bg-gray-800 px-4 py-2 text-xs font-semibold uppercase tracking-widest text-white transition hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                Cadastrar aluno
            </a>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="rounded-md border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
                    {{ session('success') }}
                </div>
            @endif

            <div class="grid gap-4 sm:grid-cols-3">
                <div class="rounded-lg bg-white p-5 shadow-sm">
                    <p class="text-sm font-medium text-gray-500">Total de alunos</p>
                    <p class="mt-2 text-3xl font-semibold text-gray-900">{{ $total }}</p>
                </div>
                <div class="rounded-lg bg-white p-5 shadow-sm">
                    <p class="text-sm font-medium text-gray-500">Contas ativas</p>
                    <p class="mt-2 text-3xl font-semibold text-gray-900">{{ $active }}</p>
                </div>
                <div class="rounded-lg bg-white p-5 shadow-sm">
                    <p class="text-sm font-medium text-gray-500">Contas inativas</p>
                    <p class="mt-2 text-3xl font-semibold text-gray-900">{{ $inactive }}</p>
                </div>
            </div>

            <form method="GET" action="{{ route('professor.students.index') }}" class="rounded-lg bg-white p-4 shadow-sm">
                <label for="search" class="text-sm font-medium text-gray-700">Pesquisar por nome, e-mail ou RM</label>
                <div class="mt-2 flex flex-col gap-3 sm:flex-row">
                    <input id="search" name="search" value="{{ $search }}" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" type="search">
                    <button class="inline-flex items-center justify-center rounded-md bg-gray-800 px-4 py-2 text-sm font-semibold text-white transition hover:bg-gray-700" type="submit">
                        Pesquisar
                    </button>
                    @if ($search !== '')
                        <a href="{{ route('professor.students.index') }}" class="inline-flex items-center justify-center rounded-md border border-gray-300 px-4 py-2 text-sm font-semibold text-gray-700 transition hover:bg-gray-50">
                            Limpar
                        </a>
                    @endif
                </div>
            </form>

            <div class="overflow-hidden rounded-lg bg-white shadow-sm">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Aluno</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">RM</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Curso</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Turma</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Situação</th>
                                <th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wider text-gray-500">Ações</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white">
                            @forelse ($students as $student)
                                <tr>
                                    <td class="px-4 py-4">
                                        <p class="font-medium text-gray-900">{{ $student->user->name }}</p>
                                        <p class="text-sm text-gray-500">{{ $student->user->email }}</p>
                                    </td>
                                    <td class="px-4 py-4 text-sm text-gray-700">{{ $student->rm }}</td>
                                    <td class="px-4 py-4 text-sm text-gray-700">{{ $student->course->name }}</td>
                                    <td class="px-4 py-4 text-sm text-gray-700">{{ $student->class_name }}</td>
                                    <td class="px-4 py-4">
                                        @if ($student->user->isActive())
                                            <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-800">Ativa</span>
                                        @else
                                            <span class="rounded-full bg-gray-200 px-3 py-1 text-xs font-semibold text-gray-700">Inativa</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-4 text-right text-sm">
                                        <a href="{{ route('professor.students.show', $student) }}" class="font-semibold text-indigo-700 hover:text-indigo-900">Visualizar</a>
                                        <span class="mx-2 text-gray-300">|</span>
                                        <a href="{{ route('professor.students.edit', $student) }}" class="font-semibold text-indigo-700 hover:text-indigo-900">Editar</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-4 py-8 text-center text-sm text-gray-500">
                                        Nenhum aluno encontrado.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{ $students->links() }}
        </div>
    </div>
</x-app-layout>
