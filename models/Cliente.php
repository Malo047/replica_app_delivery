<?php

class Cliente {
    private string $nome;
    private string $sobrenome;
    private int $numeroTelefone;

    //getters

    public function getNome() {
        return $this->nome;
    }
    public function getSobrenome() {
        return $this->sobrenome;
    }
    public function getNumeroTelefone() {
        return $this->numeroTelefone;
    }

    //setters

    public function setNome(string $nome) {
        $this->nome = $nome;
    }
    public function setSobrenome(string $sobrenome) {
        $this->sobrenome = $sobrenome;
    }
    public function setNumeroTelefone(int $numeroTelefone) {
        $this->numeroTelefone = $numeroTelefone;
    }
}