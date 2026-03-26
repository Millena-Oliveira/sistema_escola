<?php
// Arquivo: login.php
// Página de login

session_start();
include 'conexao.php';
include 'autenticacao.php';

$erro = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'] ?? '';
    $senha = $_POST['senha'] ?? '';
    
    if (empty($email) || empty($senha)) {
        $erro = 'Por favor, preencha todos os campos.';
    } else {
        if (fazerLogin($email, $senha, $conexao)) {
            header("Location: dashboard.php");
            exit();
        } else {
            $erro = 'Email ou senha incorretos.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Gestão Escolar</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container-formulario">
        <div class="box-formulario">
            <h1>Login</h1>
            
            <?php if (!empty($erro)): ?>
                <div class="mensagem-erro">
                    <?php echo $erro; ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="grupo-formulario">
                    <label for="email">Email:</label>
                    <input type="email" id="email" name="email" required>
                </div>
                
                <div class="grupo-formulario">
                    <label for="senha">Senha:</label>
                    <input type="password" id="senha" name="senha" required>
                </div>
                
                <button type="submit" class="btn btn-login">Entrar</button>
            </form>
            
            <p class="link-alternativo">
                Não tem uma conta? <a href="cadastro.php">Cadastre-se aqui</a>
            </p>
            
            <p class="link-alternativo">
                <a href="index.php">Voltar à página inicial</a>
            </p>
        </div>
    </div>
</body>
</html>
