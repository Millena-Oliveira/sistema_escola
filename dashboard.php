<?php
// Arquivo: dashboard.php
// Painel principal do usuário

include 'conexao.php';
include 'autenticacao.php';

verificarLogin();

$usuario_nome = $_SESSION['usuario_nome'];
$usuario_tipo = $_SESSION['usuario_tipo'];
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Gestão Escolar</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container-dashboard">
        <nav class="navbar">
            <div class="navbar-brand">
                <h2>Gestão Escolar</h2>
            </div>
            <div class="navbar-menu">
                <a href="dashboard.php" class="nav-link ativo">Dashboard</a>
                <a href="avisos.php" class="nav-link">Avisos</a>
                <a href="atividades.php" class="nav-link">Atividades</a>
                <a href="logout.php" class="nav-link">Sair</a>
            </div>
        </nav>
        
        <div class="container-conteudo">
            <div class="box-boas-vindas">
                <h1>Bem-vindo, <?php echo htmlspecialchars($usuario_nome); ?>!</h1>
                <p>Tipo de usuário: <strong><?php echo htmlspecialchars($usuario_tipo); ?></strong></p>
            </div>
            
            <div class="box-opcoes-dashboard">
                <div class="opcao-dashboard">
                    <h3>📢 Avisos</h3>
                    <p>Visualize os avisos mais recentes da escola</p>
                    <a href="avisos.php" class="btn btn-primario">Ir para Avisos</a>
                </div>
                
                <div class="opcao-dashboard">
                    <h3>📝 Atividades</h3>
                    <p>Consulte as atividades e seus prazos</p>
                    <a href="atividades.php" class="btn btn-primario">Ir para Atividades</a>
                </div>
                
                <?php if ($usuario_tipo == 'Administrador'): ?>
                    <div class="opcao-dashboard">
                        <h3>⚙️ Gerenciar Avisos</h3>
                        <p>Crie, edite ou delete avisos do sistema</p>
                        <a href="avisos.php?acao=gerenciar" class="btn btn-primario">Gerenciar Avisos</a>
                    </div>
                <?php endif; ?>
                
                <?php if ($usuario_tipo == 'Professor'): ?>
                    <div class="opcao-dashboard">
                        <h3>➕ Criar Atividade</h3>
                        <p>Cadastre novas atividades para suas turmas</p>
                        <a href="atividades.php?acao=criar" class="btn btn-primario">Criar Atividade</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>
