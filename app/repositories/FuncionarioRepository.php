<?php

namespace app\repositories;

use app\database\ConnectionFactory;
use app\models\Funcionario;
use PDO;

class FuncionarioRepository{
    private PDO $connection;

    function __construct(){
        $this->connection = ConnectionFactory::getConnection();
    }

    public function getFuncionarios(): array{
        $stm = $this->connection->prepare("SELECT * FROM funcionarios");
        $stm->execute();

        $funcionarios = $stm->fetchAll();

        return $funcionarios;
    }

    public function getFuncionario(string $cpf){
        $stm = $this->connection->prepare("SELECT * FROM funcionarios WHERE cpf = :cpf");
        $stm->bindValue('cpf', $cpf);
        $stm->execute();

        $funcionario = $stm->fetch();

        return $funcionario;
    }

    public function updateFuncionario(Funcionario $funcionario): bool{
        $sql = "UPDATE funcionarios SET nome_completo = :nome_completo, data_nascimento = :data_nascimento, email = :email, numero_telefone = :numero_telefone WHERE cpf = :cpf";
        $stmt = $this->connection->prepare($sql);
        $stmt->bindValue(':nome_completo', $funcionario->getNomeCompleto());
        $stmt->bindValue(':data_nascimento', $funcionario->getDataNascimento());
        $stmt->bindValue(':email', $funcionario->getEmail());
        $stmt->bindValue(':numero_telefone', $funcionario->getNumeroTelefone());
        $stmt->bindValue(':cpf', $funcionario->getCpf());
        
        return $stmt->execute();
    }

    public function deleteFuncionario(string $cpf): bool {
        $sql = "DELETE FROM funcionarios WHERE cpf = :cpf";
        $stmt = $this->connection->prepare($sql);
        $stmt->bindValue(':cpf', $cpf);
        
        return $stmt->execute();
    }

    public function saveFuncionario(Funcionario $funcionario){

        $sql = "INSERT INTO funcionarios (cpf, nome_completo, data_nascimento, email, senha, numero_telefone, bolotas, desempenho) " .
            "VALUES(:cpf, :nome_completo, :data_nascimento, :email, :senha, :numero_telefone, :bolotas, :desempenho)";

        $stmt = $this->connection->prepare($sql);
        $stmt->bindValue(':cpf', $funcionario->getCpf());
        $stmt->bindValue(':nome_completo', $funcionario->getNomeCompleto());
        $stmt->bindValue(':data_nascimento', $funcionario->getDataNascimento());
        $stmt->bindValue(':email', $funcionario->getEmail());
        $stmt->bindValue(':senha', $funcionario->getSenha());
        $stmt->bindValue(':numero_telefone', $funcionario->getNumeroTelefone());
        $stmt->bindValue(':bolotas', $funcionario->getBolotas());
        $stmt->bindValue(':desempenho', $funcionario->getDesempenho());

        return $stmt->execute();
    }
}
