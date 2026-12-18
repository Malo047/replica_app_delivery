<?php

require_once __DIR__.'/../credentials/conn.php';

function buscarClientes() {
    $pdo = conectarServidor();

    try{
        $query = "SELECT * from clientes;";
        
        $stmt = $pdo->prepare($query);

        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        echo"Erro: " . $e->getMessage();
    }
}

function cadastrarCliente(string $nome, string $sobrenome, string $telefone) {

    $pdo = conectarServidor();

    try {
        $query = "INSERT INTO clientes (nome, sobrenome, telefone)
              VALUES (:nome, :sobrenome, :telefone)";

        $stmt = $pdo->prepare($query);

        $stmt->execute([
            ":nome" => $nome,
            ":sobrenome" => $sobrenome,
            ":telefone" => $telefone
        ]);
        echo"Cadastrado";
    } catch (PDOException $e) {

        echo"Erro".$e->getMessage();

        throw new Exception("Não foi possível cadastrar o cliente");
    }
}