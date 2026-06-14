<?php

$host_banco  = 'localhost';
$nome_banco  = 'contafacil';
$usuario_banco = 'root';
$senha_banco   = '';

$conexao = null;

try {
    $conexao = new PDO(
        "mysql:host={$host_banco};dbname={$nome_banco};charset=utf8mb4",
        $usuario_banco,
        $senha_banco
    );
    $conexao->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $erro) {

    $conexao = null;
}
