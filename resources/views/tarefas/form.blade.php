<x-layout :titulo="$tarefa->exists ? 'Editar tarefa' : 'Nova tarefa'">
    <main class="page"><section class="form-wrap">
        <h2>{{ $tarefa->exists ? 'Editar tarefa' : 'Criar uma tarefa' }}</h2>
        <p class="form-intro">Preencha os dados para organizar sua próxima atividade.</p>
        <form method="POST" action="{{ $tarefa->exists ? route('tarefas.update', $tarefa) : route('tarefas.store') }}">
            @csrf @if ($tarefa->exists) @method('PUT') @endif
            <div class="form-grid">
                <div class="field full"><label for="title">Nome da tarefa</label><input id="title" name="title" value="{{ old('title', $tarefa->title) }}" maxlength="120" required placeholder="Ex.: Finalizar atividade de PHP">@error('title') <span class="error">{{ $message }}</span> @enderror</div>
                <div class="field full"><label for="description">Descrição (opcional)</label><textarea id="description" name="description" maxlength="2000" placeholder="Adicione algum detalhe...">{{ old('description', $tarefa->description) }}</textarea>@error('description') <span class="error">{{ $message }}</span> @enderror</div>
                <div class="field"><label for="category">Categoria</label><input id="category" name="category" value="{{ old('category', $tarefa->category) }}" maxlength="40" required placeholder="Estudos, trabalho...">@error('category') <span class="error">{{ $message }}</span> @enderror</div>
                <div class="field"><label for="priority">Prioridade</label><select id="priority" name="priority"><option value="baixa" @selected(old('priority', $tarefa->priority ?: 'media') === 'baixa')>Baixa</option><option value="media" @selected(old('priority', $tarefa->priority ?: 'media') === 'media')>Média</option><option value="alta" @selected(old('priority', $tarefa->priority ?: 'media') === 'alta')>Alta</option></select>@error('priority') <span class="error">{{ $message }}</span> @enderror</div>
                <div class="field"><label for="due_date">Prazo</label><input id="due_date" type="date" name="due_date" value="{{ old('due_date', $tarefa->due_date?->format('Y-m-d')) }}">@error('due_date') <span class="error">{{ $message }}</span> @enderror</div>
                <div class="field"><label for="status">Etapa</label><select id="status" name="status"><option value="a_fazer" @selected(old('status', $tarefa->status ?: 'a_fazer') === 'a_fazer')>A fazer</option><option value="em_andamento" @selected(old('status', $tarefa->status ?: 'a_fazer') === 'em_andamento')>Em andamento</option><option value="concluido" @selected(old('status', $tarefa->status ?: 'a_fazer') === 'concluido')>Concluído</option></select>@error('status') <span class="error">{{ $message }}</span> @enderror</div>
            </div>
            <div class="form-actions"><a class="btn" href="{{ route('tarefas.index') }}">Cancelar</a><button class="btn btn-primary" type="submit">{{ $tarefa->exists ? 'Salvar alterações' : 'Criar tarefa' }}</button></div>
        </form>
    </section></main>
</x-layout>
