<?php

namespace app\models;

class Funcionario{
    private int $id; //não se faz operação com o id nesse programa e tals... por isso nao tem getter e setter, mas ainda é um atributo do funcionario, que no projeto original pode ser utilizado.
    private string $cpf;
    private string $nomeCompleto;
    private string $dataNascimento;
    private string $email;
    private string $senha;
    private string $numeroTelefone;
    private int $bolotas;
    private int $desempenho;

    public function getCpf(): string{
        return $this->cpf;
    }

    public function setCpf(string $cpf): self{
        $this->cpf = $cpf;

        return $this;
    }

    public function getNomeCompleto(): string{
        return $this->nomeCompleto;
    }

    public function setNomeCompleto(string $nomeCompleto): self{
        $this->nomeCompleto = $nomeCompleto;

        return $this;
    }

    public function getDataNascimento(): string{
        return $this->dataNascimento;
    }

    public function setDataNascimento(string $dataNascimento): self{
        $this->dataNascimento = $dataNascimento;

        return $this;
    }

    public function getEmail(): string{
        return $this->email;
    }

    public function setEmail(string $email): self{
        $this->email = $email;

        return $this;
    }

    public function getSenha(): string{
        return $this->senha;
    }

    public function setSenha(string $senha): self{
        $this->senha = $senha;

        return $this;
    }

    public function getNumeroTelefone(): string{
        return $this->numeroTelefone;
    }

    public function setNumeroTelefone(string $numeroTelefone): self{
        $this->numeroTelefone = $numeroTelefone;

        return $this;
    }

    public function getBolotas(): string{
        return $this->bolotas;
    }

    public function setBolotas(string $bolotas): self{
        $this->bolotas = $bolotas;

        return $this;
    }

    public function getDesempenho(): string{
        return $this->desempenho;
    }

    public function setDesempenho(string $desempenho): self{
        $this->desempenho = $desempenho;

        return $this;
    }
}