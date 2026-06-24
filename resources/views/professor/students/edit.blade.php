<x-app-layout>
    <x-slot name="header">
        <h1 class="text-xl font-semibold leading-tight text-gray-800">
            Editar Aluno
        </h1>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('professor.students.update', $studentProfile) }}" class="space-y-6 rounded-lg bg-white p-6 shadow-sm">
                @csrf
                @method('PUT')

                <div>
                    <x-input-label for="name" value="Nome" />
                    <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $studentProfile->user->name)" required autofocus />
                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="email" value="E-mail" />
                    <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email', $studentProfile->user->email)" required />
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <div class="grid gap-6 sm:grid-cols-3">
                    <div>
                        <x-input-label for="rm" value="RM" />
                        <x-text-input id="rm" name="rm" type="text" class="mt-1 block w-full" :value="old('rm', $studentProfile->rm)" required />
                        <x-input-error :messages="$errors->get('rm')" class="mt-2" />
                    </div>
                    <div>
                        <x-input-label for="course_id" value="Curso" />
                        <select id="course_id" name="course_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                            @foreach ($courses as $course)
                                <option value="{{ $course->id }}" @selected((string) old('course_id', $studentProfile->course_id) === (string) $course->id)>{{ $course->name }}</option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('course_id')" class="mt-2" />
                    </div>
                    <div>
                        <x-input-label for="class_name" value="Turma" />
                        <x-text-input id="class_name" name="class_name" type="text" class="mt-1 block w-full" :value="old('class_name', $studentProfile->class_name)" required />
                        <x-input-error :messages="$errors->get('class_name')" class="mt-2" />
                    </div>
                </div>

                <div class="flex flex-col gap-3 sm:flex-row sm:justify-end">
                    <a href="{{ route('professor.students.show', $studentProfile) }}" class="inline-flex items-center justify-center rounded-md border border-gray-300 px-4 py-2 text-sm font-semibold text-gray-700 transition hover:bg-gray-50">
                        Cancelar
                    </a>
                    <x-primary-button>
                        Salvar
                    </x-primary-button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
