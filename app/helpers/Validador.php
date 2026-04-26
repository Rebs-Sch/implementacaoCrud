<?php 

namespace app\helpers;
use app\services\FuncionarioService;

class Validador {
    private FuncionarioService $funcionarioService;
    private array $erros = [];

    public function __construct(){
        $this->funcionarioService = new FuncionarioService();
    }

    public function validarFuncionario($cpf, $nomeCompleto, $dataNascimento, $email, $senha, $numeroTelefone){
        $this->obrigatorio('cpf', $cpf)
            ->obrigatorio('nomeCompleto', $nomeCompleto, "insira o nome completo")
            ->obrigatorio('dataNascimento', $dataNascimento, "insira a data de nascimento")
            ->obrigatorio('email', $email)
            ->obrigatorio('senha', $senha)
            ->obrigatorio('numeroTelefone', $numeroTelefone);

        if ($this->funcionarioService->getFuncionario($cpf)) {
            $this->erros['cpf'] = "Já existe um funcionário cadastrado com esse CPF";
        }
    }

    public function obrigatorio(string $campo, mixed $valor, ?string $mensagem = null) {

        //! = = 
        if (empty($valor) && $valor !== '0') {
            $this->erros[$campo] = $mensagem ?? "O campo {$campo} é obrigatório";
        }

        return $this;

    }

    public function temErros() : bool {

        return !empty($this->erros);

    }

    public function getErros(){
        return $this->erros;
    }

}

