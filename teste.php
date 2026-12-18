<?php

require __DIR__.'/credentials/conn.php';
require __DIR__.'/database/conn_clientes.php';

cadastrarCliente("Milena", "Alemão", "47996012777");
$clientes = buscarClientes();

print_r($clientes);