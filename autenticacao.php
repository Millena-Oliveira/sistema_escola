<?php
// Arquivo: autenticacao.php
// Funções de autenticação do sistema

// Inicia a sessão apenas se ainda não existir uma.
// Isso evita o Notice "session_start(): Ignoring session_start() because a session is already active".
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Função para fazer login
function fazerLogin($email, $senha, $conexao) {
    // Preparar a consulta para evitar SQL Injection
    $stmt = $conexao->prepare("SELECT id, nome, email, tipo, senha FROM usuarios WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows === 0) {
        return false;
    }

    $usuario = $resultado->fetch_assoc();

    // Verificar senha usando password_verify (suporta hashes como $2y$...)
    if (!password_verify($senha, $usuario['senha'])) {
        return false;
    }

    $_SESSION['usuario_id'] = $usuario['id'];
    $_SESSION['usuario_nome'] = $usuario['nome'];
    $_SESSION['usuario_email'] = $usuario['email'];
    $_SESSION['usuario_tipo'] = $usuario['tipo'];
    return true;
}

// Função para fazer logout
function fazerLogout() {
    session_destroy();
    header("Location: index.php");
    exit();
}

// Função para verificar se o usuário está logado
function verificarLogin() {
    if (!isset($_SESSION['usuario_id'])) {
        header("Location: index.php");
        exit();
    }
}

// Função para verificar tipo de usuário
function verificarTipo($tipo_permitido) {
    if ($_SESSION['usuario_tipo'] != $tipo_permitido) {
        header("Location: dashboard.php");
        exit();
    }
}

// Função para registrar novo usuário
function registrarUsuario($nome, $email, $senha, $tipo, $conexao) {
    // Verificar se o email já existe
    $stmt = $conexao->prepare("SELECT id FROM usuarios WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $resultado = $stmt->get_result();
    
    if ($resultado->num_rows > 0) {
        return false; // Email já existe
    }
    
    // Inserir novo usuário
    $stmt = $conexao->prepare("INSERT INTO usuarios (nome, email, senha, tipo) VALUES (?, ?, ?, ?)");
    $senha_hash = password_hash($senha, PASSWORD_DEFAULT);
    $stmt->bind_param("ssss", $nome, $email, $senha_hash, $tipo);

    if ($stmt->execute()) {
        return true;
    }
    return false;
}
?>
