<x-layouts.app title="Cursos">
    <div class="mx-auto max-w-5xl space-y-8">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between border-b border-zinc-800/80 pb-6">
            <div class="flex flex-col gap-2">
                <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-white">
                    Cursos
                </h1>
                <p class="text-sm sm:text-base text-zinc-400">
                    Acompanhe as trilhas completas de aprendizado disponíveis no Clube Full-Stack.
                </p>
            </div>

            @if (auth()->user()?->is_admin)
                <a
                    href="{{ Route::has('courses.create') ? route('courses.create') : '#' }}"
                    class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl bg-brand px-4 py-2.5 text-sm font-semibold text-white shadow-sm shadow-brand/20 hover:bg-brand-600 active:bg-brand-800 transition-colors focus:outline-none focus:ring-2 focus:ring-brand focus:ring-offset-2 focus:ring-offset-zinc-950"
                >
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    <span>Cadastrar Curso</span>
                </a>
            @endif
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @forelse ($courses as $course)
                <div class="rounded-2xl border border-zinc-800/80 bg-zinc-900/60 p-6 flex flex-col justify-between hover:border-brand-500/40 hover:bg-zinc-900/90 transition-all">
                    <div>
                        <div class="flex items-center justify-between text-xs text-zinc-400 mb-3">
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-brand/20 px-2.5 py-0.5 font-medium text-brand-300 border border-brand-500/30">
                                Curso Completo
                            </span>
                            <span>{{ $course->lessons_count }} {{ $course->lessons_count === 1 ? 'aula' : 'aulas' }}</span>
                        </div>
                        <h2 class="text-lg font-bold text-white mb-2">{{ $course->title }}</h2>
                        <p class="text-sm text-zinc-400 leading-relaxed">{{ $course->description }}</p>
                    </div>

                    <div class="mt-6 pt-4 border-t border-zinc-800/80 flex flex-wrap items-center justify-between gap-3">
                        <span class="text-xs text-zinc-500">Gratuito</span>

                        <div class="flex flex-wrap items-center gap-3">
                            <x-admin-actions
                                :edit-url="Route::has('courses.edit') ? route('courses.edit', $course) : '#'"
                                :delete-url="Route::has('courses.destroy') ? route('courses.destroy', $course) : '#'"
                                confirm-message="Tem certeza que deseja excluir este curso?"
                            />

                            <a
                                href="{{ route('home', ['search' => $course->title]) }}"
                                class="inline-flex items-center gap-1.5 text-xs font-semibold text-brand-300 hover:text-brand-200 transition-colors"
                            >
                                <span>Ver aulas deste curso</span>
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full rounded-2xl border border-dashed border-zinc-800 p-8 text-center text-zinc-400">
                    Nenhum curso cadastrado no momento.
                </div>
            @endforelse
        </div>
    </div>
</x-layouts.app>
