<?php
// Arquivo: cadastro.php
// Página de cadastro de novo usuário

session_start();
include 'conexao.php';
include 'autenticacao.php';

$erro = '';
$sucesso = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = $_POST['nome'] ?? '';
    $email = $_POST['email'] ?? '';
    $senha = $_POST['senha'] ?? '';
    $confirmar_senha = $_POST['confirmar_senha'] ?? '';
    $tipo = $_POST['tipo'] ?? '';
    
    // Validações
    if (empty($nome) || empty($email) || empty($senha) || empty($confirmar_senha) || empty($tipo)) {
        $erro = 'Por favor, preencha todos os campos.';
    } elseif ($senha != $confirmar_senha) {
        $erro = 'As senhas não conferem.';
    } elseif (strlen($senha) < 6) {
        $erro = 'A senha deve ter pelo menos 6 caracteres.';
    } else {
        if (registrarUsuario($nome, $email, $senha, $tipo, $conexao)) {
            $sucesso = 'Cadastro realizado com sucesso! <a href="login.php">Clique aqui para fazer login</a>';
        } else {
            $erro = 'Este email já está registrado no sistema.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro - Gestão Escolar</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container-formulario">
        <div class="box-formulario">
            <h1>Criar Conta</h1>
            
            <?php if (!empty($erro)): ?>
                <div class="mensagem-erro">
                    <?php echo $erro; ?>
                </div>
            <?php endif; ?>
            
            <?php if (!empty($sucesso)): ?>
                <div class="mensagem-sucesso">
                    <?php echo $sucesso; ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="grupo-formulario">
                    <label for="nome">Nome Completo:</label>
                    <input type="text" id="nome" name="nome" required>
                </div>
                
                <div class="grupo-formulario">
                    <label for="email">Email:</label>
                    <input type="email" id="email" name="email" required>
                </div>
                
                <div class="grupo-formulario">
                    <label for="tipo">Tipo de Usuário:</label>
                    <select id="tipo" name="tipo" required>
                        <option value="">Selecione uma opção</option>
                        <option value="Aluno">Aluno</option>
                        <option value="Professor">Professor</option>
                        <option value="Administrador">Administrador</option>
                    </select>
                </div>
                
                <div class="grupo-formulario">
                    <label for="senha">Senha:</label>
                    <input type="password" id="senha" name="senha" required>
                </div>
                
                <div class="grupo-formulario">
                    <label for="confirmar_senha">Confirmar Senha:</label>
                    <input type="password" id="confirmar_senha" name="confirmar_senha" required>
                </div>
                
                <button type="submit" class="btn btn-cadastro">Cadastrar</button>
            </form>
            
            <p class="link-alternativo">
                Já tem uma conta? <a href="login.php">Faça login aqui</a>
            </p>
            
            <p class="link-alternativo">
                <a href="index.php">Voltar à página inicial</a>
            </p>
        </div>
    </div>
</body>
</html>
