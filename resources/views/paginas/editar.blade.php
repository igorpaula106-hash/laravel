<x-layout titulo="Editar">
    <form action="../atualizar/{{$dado->id}}" method="GET">
        <br><br>
        <label>Código </label>
        <input type="number" name="id" 
        value="{{$dado->id}}" disabled required/>

        <br><br>
        <label>Data Evento </label>
        <input type="date" name="dataEvento" 
        value="{{$dado->dataEvento}}" required/>

        <br><br>
        <label>Descrição </label>
        <input type="text" name="descricao" 
        value="{{$dado->descricao}}" required/>

        <br><br>
        <button type="submit">Atualizar</button>
    </form>
    <br><br>
    <button type="button" class="btn-solid theme-primary" data-bs-toggle="dialog" data-bs-target="#exampleDialog">
        Excluir
    </button>

    <dialog class="dialog" id="exampleDialog" aria-labelledby="exampleDialogLabel">
    <div class="dialog-header">
        <h1 class="dialog-title" id="exampleDialogLabel">Excluir</h1>
        <button type="button" class="btn-close" data-bs-dismiss="dialog" aria-label="Close"></button>
    </div>
    <div class="dialog-body">
        <p>Tem certeza que deseja excluir o compromisso: {{$dado->descricao}}?</p>
    </div>
    <div class="dialog-footer">
        <button type="button" class="btn-solid theme-secondary" data-bs-dismiss="dialog">Não</button>
        <a type="button" class="btn-solid theme-primary" href="/excluir/{{$dado->id}}">Sim</a>
    </div>
    </dialog>

    <a href="/consultar">
        <button>Voltar</button>
    </a>
</x-layout>