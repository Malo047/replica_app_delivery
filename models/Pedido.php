<?php
require "./models/Cliente.php";
require "./models/Endereco.php";

class Pedido {
    
    private array $itens;
    private float $valorTotal;
    private Cliente $cliente;
    private Endereco $endereco;
}