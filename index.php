<?php
// Arquivo: index.php
// Página inicial do sistema

session_start();

// Se o usuário já está logado, redirecionar para o dashboard
if (isset($_SESSION['usuario_id'])) {
    header("Location: dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestão Escolar - Sistema de Organização</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container-principal">
        <div class="box-boas-vindas">
            <h1>Bem-vindo ao Sistema de Gestão Escolar</h1>
            <p>Centralize suas informações acadêmicas em um único lugar</p>
            
            <div class="box-opcoes">
                <div class="opcao">
                    <h2>Já tem uma conta?</h2>
                    <p>Acesse o sistema com suas credenciais</p>
                    <a href="login.php" class="btn btn-login">Fazer Login</a>
                </div>
                
                <div class="opcao">
                    <h2>Não tem uma conta?</h2>
                    <p>Crie uma nova conta para começar</p>
                    <a href="cadastro.php" class="btn btn-cadastro">Criar Conta</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
