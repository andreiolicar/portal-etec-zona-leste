<x-app-layout>
    <x-slot name="header">
        <h1 class="text-xl font-semibold leading-tight text-gray-800">
            Painel do Aluno
        </h1>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
            <section class="rounded-lg bg-white p-6 shadow-sm">
                <h2 class="text-lg font-semibold text-gray-900">{{ auth()->user()->name }}</h2>
                <p class="mt-1 text-sm text-gray-500">{{ auth()->user()->email }}</p>

                @if ($studentProfile)
                    <dl class="mt-6 grid gap-4 text-sm sm:grid-cols-2 lg:grid-cols-4">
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
                        <div>
                            <dt class="font-medium text-gray-500">Situação</dt>
                            <dd class="mt-1 text-gray-900">{{ auth()->user()->isActive() ? 'Ativa' : 'Inativa' }}</dd>
                        </div>
                    </dl>
                @else
                    <p class="mt-4 text-sm text-gray-600">
                        Seu perfil acadêmico ainda não foi cadastrado.
                    </p>
                @endif
            </section>

            <section class="rounded-lg bg-white p-6 shadow-sm">
                <h2 class="text-lg font-semibold text-gray-900">Notas</h2>

                <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($bimesters as $bimester)
                        @php($grade = $gradesByBimester->get($bimester))
                        <article class="rounded-lg border border-gray-200 p-4">
                            <p class="text-sm font-medium text-gray-500">{{ $bimester }}º bimestre</p>
                            <p class="mt-3 text-2xl font-semibold text-gray-900">
                                {{ $grade?->concept?->value ?? 'Não lançada' }}
                            </p>
                            <p class="mt-2 text-sm text-gray-600">
                                {{ $grade?->concept?->label() ?? 'Aguardando lançamento pelo professor.' }}
                            </p>
                        </article>
                    @endforeach
                </div>
            </section>

            <section class="rounded-lg bg-white p-6 shadow-sm">
                <h2 class="text-lg font-semibold text-gray-900">Significado dos conceitos</h2>
                <dl class="mt-4 grid gap-3 text-sm sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($concepts as $concept)
                        <div class="rounded-md border border-gray-200 p-3">
                            <dt class="font-semibold text-gray-900">{{ $concept->value }}</dt>
                            <dd class="mt-1 text-gray-600">{{ $concept->label() }}</dd>
                        </div>
                    @endforeach
                </dl>
            </section>
        </div>
    </div>
</x-app-layout>
