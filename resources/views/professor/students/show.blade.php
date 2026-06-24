<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <h1 class="text-xl font-semibold leading-tight text-gray-800">
                Dados do Aluno
            </h1>
            <a href="{{ route('professor.students.index') }}" class="text-sm font-semibold text-indigo-700 hover:text-indigo-900">
                Voltar para alunos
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

            <div class="grid gap-6 lg:grid-cols-3">
                <section class="rounded-lg bg-white p-6 shadow-sm lg:col-span-1">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <h2 class="text-lg font-semibold text-gray-900">{{ $studentProfile->user->name }}</h2>
                            <p class="mt-1 text-sm text-gray-500">{{ $studentProfile->user->email }}</p>
                        </div>
                        @if ($studentProfile->user->isActive())
                            <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-800">Ativa</span>
                        @else
                            <span class="rounded-full bg-gray-200 px-3 py-1 text-xs font-semibold text-gray-700">Inativa</span>
                        @endif
                    </div>

                    <dl class="mt-6 space-y-4 text-sm">
                        <div>
                            <dt class="font-medium text-gray-500">RM</dt>
                            <dd class="mt-1 text-gray-900">{{ $studentProfile->rm }}</dd>
                        </div>
                        <div>
                            <dt class="font-medium text-gray-500">Curso</dt>
                            <dd class="mt-1 text-gray-900">{{ $studentProfile->course->name }}</dd>
                        </div>
                        <div>
                            <dt class="font-medium text-gray-500">Turma</dt>
                            <dd class="mt-1 text-gray-900">{{ $studentProfile->class_name }}</dd>
                        </div>
                    </dl>

                    <div class="mt-6 flex flex-col gap-3">
                        <a href="{{ route('professor.students.edit', $studentProfile) }}" class="inline-flex items-center justify-center rounded-md bg-gray-800 px-4 py-2 text-sm font-semibold text-white transition hover:bg-gray-700">
                            Editar dados
                        </a>
                        <a href="{{ route('professor.students.password.edit', $studentProfile) }}" class="inline-flex items-center justify-center rounded-md border border-gray-300 px-4 py-2 text-sm font-semibold text-gray-700 transition hover:bg-gray-50">
                            Redefinir senha
                        </a>
                        <form method="POST" action="{{ route('professor.students.status.update', $studentProfile) }}">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="is_active" value="{{ $studentProfile->user->isActive() ? '0' : '1' }}">
                            <button type="submit" class="w-full rounded-md border border-gray-300 px-4 py-2 text-sm font-semibold text-gray-700 transition hover:bg-gray-50">
                                {{ $studentProfile->user->isActive() ? 'Desativar conta' : 'Ativar conta' }}
                            </button>
                        </form>
                    </div>
                </section>

                <section class="rounded-lg bg-white p-6 shadow-sm lg:col-span-2">
                    <h2 class="text-lg font-semibold text-gray-900">Notas bimestrais</h2>

                    <div class="mt-6 grid gap-5 md:grid-cols-2">
                        @foreach ($bimesters as $bimester)
                            @php($grade = $gradesByBimester->get($bimester))
                            <form method="POST" action="{{ route('professor.students.grades.store', [$studentProfile, $bimester]) }}" class="rounded-lg border border-gray-200 p-4">
                                @csrf
                                @method('PUT')

                                <div class="flex items-center justify-between gap-3">
                                    <h3 class="font-semibold text-gray-900">{{ $bimester }}º bimestre</h3>
                                    <span class="text-sm text-gray-500">
                                        {{ $grade?->concept?->value ?? 'Não lançada' }}
                                    </span>
                                </div>

                                <div class="mt-4">
                                    <label for="concept-{{ $bimester }}" class="text-sm font-medium text-gray-700">Conceito</label>
                                    <select id="concept-{{ $bimester }}" name="concept" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                                        <option value="">Selecione</option>
                                        @foreach ($concepts as $concept)
                                            <option value="{{ $concept->value }}" @selected(old('concept', $grade?->concept?->value) === $concept->value)>
                                                {{ $concept->value }} - {{ $concept->label() }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <x-input-error :messages="$errors->get('concept')" class="mt-2" />
                                </div>

                                <div class="mt-4">
                                    <label for="observation-{{ $bimester }}" class="text-sm font-medium text-gray-700">Observação</label>
                                    <textarea id="observation-{{ $bimester }}" name="observation" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('observation', $grade?->observation) }}</textarea>
                                    <x-input-error :messages="$errors->get('observation')" class="mt-2" />
                                </div>

                                <button type="submit" class="mt-4 inline-flex w-full items-center justify-center rounded-md bg-gray-800 px-4 py-2 text-sm font-semibold text-white transition hover:bg-gray-700">
                                    Salvar nota
                                </button>
                            </form>
                        @endforeach
                    </div>
                </section>
            </div>
        </div>
    </div>
</x-app-layout>
