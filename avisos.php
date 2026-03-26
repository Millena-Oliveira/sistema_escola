<?php
// Arquivo: avisos.php
// Página de avisos

include 'conexao.php';
include 'autenticacao.php';
include 'avisos_funcoes.php';

verificarLogin();

$usuario_tipo = $_SESSION['usuario_tipo'];
$acao = $_GET['acao'] ?? '';
$mensagem = '';
$erro = '';

// Processar ações de administrador
if ($usuario_tipo == 'Administrador') {
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        if (isset($_POST['acao_criar'])) {
            $titulo = $_POST['titulo'] ?? '';
            $descricao = $_POST['descricao'] ?? '';
            
            if (empty($titulo) || empty($descricao)) {
                $erro = 'Por favor, preencha todos os campos.';
            } else {
                if (criarAviso($titulo, $descricao, $conexao)) {
                    $mensagem = 'Aviso criado com sucesso!';
                    $acao = '';
                } else {
                    $erro = 'Erro ao criar o aviso.';
                }
            }
        } elseif (isset($_POST['acao_atualizar'])) {
            $id = $_POST['id'] ?? '';
            $titulo = $_POST['titulo'] ?? '';
            $descricao = $_POST['descricao'] ?? '';
            
            if (empty($titulo) || empty($descricao)) {
                $erro = 'Por favor, preencha todos os campos.';
            } else {
                if (atualizarAviso($id, $titulo, $descricao, $conexao)) {
                    $mensagem = 'Aviso atualizado com sucesso!';
                    $acao = '';
                } else {
                    $erro = 'Erro ao atualizar o aviso.';
                }
            }
        } elseif (isset($_POST['acao_deletar'])) {
            $id = $_POST['id'] ?? '';
            if (deletarAviso($id, $conexao)) {
                $mensagem = 'Aviso deletado com sucesso!';
                $acao = '';
            } else {
                $erro = 'Erro ao deletar o aviso.';
            }
        }
    }
}

// Obter avisos
$avisos = listarAvisos($conexao);
$aviso_edicao = null;

if ($acao == 'editar' && isset($_GET['id'])) {
    $aviso_edicao = obterAviso($_GET['id'], $conexao);
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Avisos - Gestão Escolar</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container-dashboard">
        <nav class="navbar">
            <div class="navbar-brand">
                <h2>Gestão Escolar</h2>
            </div>
            <div class="navbar-menu">
                <a href="dashboard.php" class="nav-link">Dashboard</a>
                <a href="avisos.php" class="nav-link ativo">Avisos</a>
                <a href="atividades.php" class="nav-link">Atividades</a>
                <a href="logout.php" class="nav-link">Sair</a>
            </div>
        </nav>
        
        <div class="container-conteudo">
            <h1>Avisos</h1>
            
            <?php if (!empty($mensagem)): ?>
                <div class="mensagem-sucesso"><?php echo $mensagem; ?></div>
            <?php endif; ?>
            
            <?php if (!empty($erro)): ?>
                <div class="mensagem-erro"><?php echo $erro; ?></div>
            <?php endif; ?>
            
            <?php if ($usuario_tipo == 'Administrador'): ?>
                <div class="box-acao">
                    <?php if ($acao == 'criar' || $acao == 'editar'): ?>
                        <h2><?php echo ($acao == 'criar') ? 'Criar Novo Aviso' : 'Editar Aviso'; ?></h2>
                        <form method="POST" action="">
                            <div class="grupo-formulario">
                                <label for="titulo">Título:</label>
                                <input type="text" id="titulo" name="titulo" value="<?php echo $aviso_edicao ? htmlspecialchars($aviso_edicao['titulo']) : ''; ?>" required>
                            </div>
                            
                            <div class="grupo-formulario">
                                <label for="descricao">Descrição:</label>
                                <textarea id="descricao" name="descricao" rows="5" required><?php echo $aviso_edicao ? htmlspecialchars($aviso_edicao['descricao']) : ''; ?></textarea>
                            </div>
                            
                            <button type="submit" name="<?php echo ($acao == 'criar') ? 'acao_criar' : 'acao_atualizar'; ?>" class="btn btn-primario">
                                <?php echo ($acao == 'criar') ? 'Criar Aviso' : 'Atualizar Aviso'; ?>
                            </button>
                            <?php if ($acao == 'editar'): ?>
                                <input type="hidden" name="id" value="<?php echo $aviso_edicao['id']; ?>">
                            <?php endif; ?>
                            <a href="avisos.php" class="btn btn-secundario">Cancelar</a>
                        </form>
                    <?php else: ?>
                        <a href="avisos.php?acao=criar" class="btn btn-primario">+ Criar Novo Aviso</a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
            
            <div class="box-lista">
                <h2>Lista de Avisos</h2>
                <?php if (count($avisos) > 0): ?>
                    <div class="lista-avisos">
                        <?php foreach ($avisos as $aviso): ?>
                            <div class="aviso-item">
                                <h3><?php echo htmlspecialchars($aviso['titulo']); ?></h3>
                                <p class="data-aviso">Publicado em: <?php echo date('d/m/Y H:i', strtotime($aviso['data_publicacao'])); ?></p>
                                <p><?php echo htmlspecialchars(substr($aviso['descricao'], 0, 150)) . '...'; ?></p>
                                
                                <?php if ($usuario_tipo == 'Administrador'): ?>
                                    <div class="acoes-aviso">
                                        <a href="avisos.php?acao=editar&id=<?php echo $aviso['id']; ?>" class="btn btn-pequeno btn-editar">Editar</a>
                                        <form method="POST" action="" style="display:inline;">
                                            <input type="hidden" name="id" value="<?php echo $aviso['id']; ?>">
                                            <button type="submit" name="acao_deletar" class="btn btn-pequeno btn-deletar" onclick="return confirm('Tem certeza?');">Deletar</button>
                                        </form>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p>Nenhum aviso disponível no momento.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>
