<?php
// Arquivo: conexao.php
// Configurações de conexão com o banco de dados MySQL

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "sistema_escola";

// Criar conexão
$conexao = new mysqli($servername, $username, $password, $dbname);

// Verificar conexão
if ($conexao->connect_error) {
    die("Erro na conexão: " . $conexao->connect_error);
}

// Definir charset para UTF-8
$conexao->set_charset("utf8");
?>
