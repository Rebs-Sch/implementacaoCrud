<?php 

namespace app\services;

use app\models\Funcionario;
use app\repositories\FuncionarioRepository;

class FuncionarioService{

    private FuncionarioRepository $repository;

    public function __construct(){
        $this->repository = new FuncionarioRepository();
    }

    public function getFuncionarios(){
        return $this->repository->getFuncionarios();
    }

    public function getFuncionario(string $cpf){
        return $this->repository->getFuncionario($cpf);
    }

    public function updateFuncionario(Funcionario $funcionario): bool{
        return $this->repository->updateFuncionario($funcionario);
    }

    public function saveFuncionario(Funcionario $funcionario){
        return $this->repository->saveFuncionario($funcionario);
    }
    
    public function deleteFuncionario(string $cpf): bool {
        return $this->repository->deleteFuncionario($cpf);
    }
}