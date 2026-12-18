<?php

class Endereco {
    private string $rua;
    private int $numeroCasa;
    private string $pontoReferencia;
    
    //getters
    public function getRua() {
        return $this->rua;
    }
    public function getNumeroCasa() {
        return $this->numeroCasa;
    }
    public function getPontoReferencia() {
        return $this->pontoReferencia;
    }

    //setters
    public function setRua(string $rua) {
        $this->rua = $rua;
    }
    public function setNumeroCasa(int $numeroCasa) {
        $this->numeroCasa = $numeroCasa;
    }
    public function setPontoReferencia(string $pontoReferencia) {
        $this->pontoReferencia = $pontoReferencia;
    }
}