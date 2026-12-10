<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    private array $statuses = ['a_fazer', 'em_andamento', 'concluido'];

    public function index(Request $request)
    {
        $query = Task::query();

        if ($request->filled('busca')) {
            $term = $request->busca;
            $query->where(function ($q) use ($term) {
                $q->where('title', 'like', "%{$term}%")
                    ->orWhere('description', 'like', "%{$term}%");
            });
        }

        if ($request->filled('categoria')) {
            $query->where('category', $request->categoria);
        }

        if ($request->filled('prioridade')) {
            $query->where('priority', $request->prioridade);
        }

        $tarefas = $query->orderByRaw("CASE WHEN due_date IS NULL THEN 1 ELSE 0 END")
            ->orderBy('due_date')
            ->latest()
            ->get();

        $categorias = Task::query()->select('category')->distinct()->orderBy('category')->pluck('category');

        $total = Task::count();
        $aFazer = Task::where('status', 'a_fazer')->count();
        $emAndamento = Task::where('status', 'em_andamento')->count();
        $concluidas = Task::where('status', 'concluido')->count();

        return view('tarefas.index', compact(
            'tarefas',
            'categorias',
            'total',
            'aFazer',
            'emAndamento',
            'concluidas'
        ));
    }

    public function create()
    {
        return view('tarefas.form', ['tarefa' => new Task()]);
    }

    public function store(Request $request)
    {
        Task::create($this->validatedData($request));

        return redirect()->route('tarefas.index')->with('sucesso', 'Tarefa criada com sucesso.');
    }

    public function edit(Task $tarefa)
    {
        return view('tarefas.form', compact('tarefa'));
    }

    public function update(Request $request, Task $tarefa)
    {
        $tarefa->update($this->validatedData($request));

        return redirect()->route('tarefas.index')->with('sucesso', 'Tarefa atualizada com sucesso.');
    }

    public function move(Request $request, Task $tarefa)
    {
        $dados = $request->validate([
            'status' => ['required', 'in:a_fazer,em_andamento,concluido'],
        ]);

        $tarefa->update($dados);

        return redirect()->route('tarefas.index')->with('sucesso', 'Etapa atualizada.');
    }

    public function destroy(Task $tarefa)
    {
        $tarefa->delete();

        return redirect()->route('tarefas.index')->with('sucesso', 'Tarefa excluída.');
    }

    private function validatedData(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:2000'],
            'category' => ['required', 'string', 'max:40'],
            'priority' => ['required', 'in:baixa,media,alta'],
            'due_date' => ['nullable', 'date'],
            'status' => ['required', 'in:a_fazer,em_andamento,concluido'],
        ]);
    }
}
