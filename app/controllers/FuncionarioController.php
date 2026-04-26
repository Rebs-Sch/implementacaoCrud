<?php

namespace app\controllers;

use app\core\Controller;
use app\helpers\Validador;
use app\models\Funcionario;
use app\services\FuncionarioService;

class FuncionarioController extends Controller
{
    private FuncionarioService $service;
    private Validador $validador;

    public function __construct()
    {
        $this->service = new FuncionarioService();
        $this->validador = new Validador();
    }

    public function listarTodos()
    {

        $data['lista'] = $this->service->getFuncionarios();
        $this->view('funcionarios/funcionarios_list', $data);
    }

    public function verFuncionario(){
        if (!isset($_GET['cpf'])) {
            $this->redirect(URL_BASE . '/funcionarios');
        }

        $cpf = $_GET['cpf'];

        $data['funcionario'] = $this->service->getFuncionario($cpf);

        $this->view('funcionarios/funcionarios_show', $data);
    }

    public function criar()
    {
        $this->autenticacaoRequired();

        $this->view('funcionarios/funcionarios_create', []);
    }

    public function editar(){
        $cpf = $_GET['cpf'];
        $data['funcionario'] = $this->service->getFuncionario($cpf);
        $this->view('funcionarios/funcionarios_edit', $data);
    }

    public function atualizar()
    {
        $funcionario = new Funcionario();
        $funcionario->setCpf($_POST['cpf']);
        $funcionario->setNomeCompleto($_POST['nomeCompleto']);
        $funcionario->setDataNascimento($_POST['dataNascimento']);
        $funcionario->setEmail($_POST['email']);
        $funcionario->setNumeroTelefone($_POST['numeroTelefone'] ?? '');
        
        $this->service->updateFuncionario($funcionario);
        $this->redirect(URL_BASE . '/funcionarios');
    }

    public function excluir() {
        $cpf = $_GET['cpf'];
        $this->service->deleteFuncionario($cpf);
        $this->redirect(URL_BASE . '/funcionarios');
    }

    //os atributos bolotas e desempenho não são cadastráveis, eles dizem a respeito de outras funcionalidades que o projeto original terá.
    public function salvar(){
        $this->adminRequired();

        $cpf = $_POST['cpf'];
        $nomeCompleto = $_POST['nomeCompleto'];
        $dataNascimento = $_POST['dataNascimento'];
        $email = $_POST['email'];
        $senha = $_POST['senha'];
        $numeroTelefone = $_POST['numeroTelefone'];

        $this->validador->validarFuncionario($cpf, $nomeCompleto, $dataNascimento, $email, $senha, $numeroTelefone);

        if ($this->validador->temErros()) {
            $data['erros'] = $this->validador->getErros();
            $data['funcionario'] = $_POST;
            $this->view('funcionarios/funcionarios_create', $data);
            return;
        }

        $funcionario = new Funcionario();

        $funcionario->setCpf($cpf);
        $funcionario->setNomeCompleto($nomeCompleto);
        $funcionario->setDataNascimento($dataNascimento);
        $funcionario->setEmail($email);
        $funcionario->setSenha($senha);
        $funcionario->setNumeroTelefone($numeroTelefone);
        $funcionario->setBolotas(0); //é um atributo que inicia em 0, mas conforme o funcionário for fazendo as atividades, ele vai ganhando essas bolotas.
        $funcionario->setDesempenho(0); //é um atributo que inicia em 0, mas conforme o funcionário for fazendo as atividades, o seu desempenho será recalculado.

        $this->service->saveFuncionario($funcionario);

        $this->redirect(URL_BASE . '/funcionarios');
    }

    public function redirecionarTeste()
    {
        $this->redirect("http://google.com");
    }
}
