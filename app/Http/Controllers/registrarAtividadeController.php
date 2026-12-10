<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\registrarAtividadeModel;//Conectar a Control e Model

class registrarAtividadeController extends Controller
{
    public function index(){
        return view('paginas.index');
    }//fim do index

    public function telaCadastro(){
        return view('paginas.cadastro');
    }//fim do cadastro
    //Criando o cadastrar/inserir na agenda
    public function store(Request $request){
        //Pegar os dados da tela
        $data      = $request->input('dataEvento');
        $descricao = $request->input('descricaoTexto');
        //Inserir no banco 
        $model = new registrarAtividadeModel();//Chamar a classe
        $model->dataEvento = $data;
        $model->descricao  = $descricao;
        //Executar
        $model->save();
        return redirect('/cadastrar');
    }//Fim do cadastrar

    public function consultar(){
        $ids = registrarAtividadeModel::all();
        return view('paginas.consultar', compact('ids'));
    }//fim do consultar

    public function editar($id){
        $dado = registrarAtividadeModel::findOrFail($id);
        return view('paginas.editar', compact('dado'));
    }//fim do editar

    public function atualizar(Request $request, $id){
        registrarAtividadeModel::where('id',$id)->update($request->all());
        return redirect('/consultar');
    }//fim do atualizar

    public function excluir(Request $request, $id){
        registrarAtividadeModel::where('id', $id)->delete($request->all());
        return redirect('/consultar');
    }//fim do método excluir
}//fim da classe
