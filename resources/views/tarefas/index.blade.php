<x-layout titulo="Meu Kanban">
    <main class="page">
        @if (session('sucesso')) <div class="flash">{{ session('sucesso') }}</div> @endif
        <section class="summary"><div class="summary-inner">
            <div class="summary-item">Total: <strong>{{ $total }} tarefas</strong></div>
            <div class="summary-item">A fazer: <strong>{{ $aFazer }}</strong></div>
            <div class="summary-item">Em andamento: <strong>{{ $emAndamento }}</strong></div>
            <div class="summary-item">Concluídas: <strong>{{ $concluidas }}</strong></div>
        </div></section>
        @php $etapas = ['a_fazer' => ['titulo' => 'A FAZER', 'classe' => 'todo'], 'em_andamento' => ['titulo' => 'EM ANDAMENTO', 'classe' => 'progress'], 'concluido' => ['titulo' => 'CONCLUÍDO', 'classe' => 'done']]; @endphp
        <section class="board">
            @foreach ($etapas as $status => $etapa)
                @php $lista = $tarefas->where('status', $status); @endphp
                <div class="column {{ $etapa['classe'] }}">
                    <div class="column-head"><h2 class="column-title">{{ $etapa['titulo'] }}</h2><span class="count">{{ $lista->count() }}</span></div>
                    <div class="task-list">
                        @forelse ($lista as $tarefa)
                            <article class="task-card">
                                <h3 class="task-title">{{ $tarefa->title }}</h3>
                                @if ($tarefa->description) <p class="task-description">{{ $tarefa->description }}</p> @endif
                                <div class="tags"><span class="tag">{{ $tarefa->category }}</span><span class="tag priority-{{ $tarefa->priority }}">{{ ucfirst($tarefa->priority === 'media' ? 'Média' : $tarefa->priority) }}</span></div>
                                <div class="task-footer">
                                    <span>{{ $tarefa->due_date ? $tarefa->due_date->format('d/m/Y') : 'Sem prazo' }}</span>
                                    <div class="task-actions">
                                        <a class="icon-btn" href="{{ route('tarefas.edit', $tarefa) }}" aria-label="Editar">✎</a>
                                        @if ($status !== 'concluido')
                                            <form method="POST" action="{{ route('tarefas.move', $tarefa) }}">@csrf @method('PATCH')
                                                <input type="hidden" name="status" value="{{ $status === 'a_fazer' ? 'em_andamento' : 'concluido' }}">
                                                <button class="icon-btn" type="submit" aria-label="Avançar etapa">→</button>
                                            </form>
                                        @else <span style="color:#28a879">✓</span> @endif
                                        <form method="POST" action="{{ route('tarefas.destroy', $tarefa) }}" data-confirm>@csrf @method('DELETE')
                                            <button class="icon-btn delete-btn" type="submit" aria-label="Excluir">⌫</button>
                                        </form>
                                    </div>
                                </div>
                            </article>
                        @empty <div class="empty">Nenhuma tarefa nesta etapa.</div> @endforelse
                    </div>
                </div>
            @endforeach
        </section>
    </main>
</x-layout>
