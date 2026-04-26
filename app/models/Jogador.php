<?php 

namespace app\models;

use DateTimeImmutable;

class Jogador {

    private int $id;
    private string $nome;
    private string $dataNascimento;
    private ?string $nacionalidade;
    private ?float $altura;
    private ?float $peso;
    private ?string $peDominante;
    private ?string $posicao;
    private ?string $time;
    private ?string $imagem;
    private DateTimeImmutable $criadoEm;

    public function getId(): int{
        return $this->id;
    }

    public function setId(int $id): self{
        $this->id = $id;

        return $this;
    }

    public function getNome(): string{
        return $this->nome;
    }

    public function setNome(string $nome): self{
        $this->nome = $nome;

        return $this;
    }

    public function getDataNascimento(): string{
        return $this->dataNascimento;
    }

    public function setDataNascimento(string $dataNascimento): self{
        $this->dataNascimento = $dataNascimento;

        return $this;
    }

    public function getNacionalidade(): ?string{
        return $this->nacionalidade;
    }

    public function setNacionalidade(?string $nacionalidade): self{
        $this->nacionalidade = $nacionalidade;

        return $this;
    }

    public function getAltura(): ?float{
        return $this->altura;
    }

    public function setAltura(?float $altura): self{
        $this->altura = $altura;

        return $this;
    }

    public function getPeso(): ?float{
        return $this->peso;
    }

    public function setPeso(?float $peso): self{
        $this->peso = $peso;

        return $this;
    }

    public function getPeDominante(): ?string{
        return $this->peDominante;
    }

    public function setPeDominante(?string $peDominante): self{
        $this->peDominante = $peDominante;

        return $this;
    }

    public function getPosicao(): ?string{
        return $this->posicao;
    }

    public function setPosicao(?string $posicao): self{
        $this->posicao = $posicao;

        return $this;
    }

    public function getTime(): ?string{
        return $this->time;
    }

    public function setTime(?string $time): self{
        $this->time = $time;

        return $this;
    }

    public function getImagem(): ?string{
        return $this->imagem;
    }

    public function setImagem(?string $imagem): self{
        $this->imagem = $imagem;

        return $this;
    }

    public function getCriadoEm(): DateTimeImmutable{
        return $this->criadoEm;
    }

    public function setCriadoEm(DateTimeImmutable $criadoEm): self{
        $this->criadoEm = $criadoEm;

        return $this;
    }
}