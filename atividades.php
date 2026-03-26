<?php
// Arquivo: atividades.php
// Página de atividades

include 'conexao.php';
include 'autenticacao.php';
include 'atividades_funcoes.php';

verificarLogin();

$usuario_tipo = $_SESSION['usuario_tipo'];
$acao = $_GET['acao'] ?? '';
$mensagem = '';
$erro = '';

// Processar ações de professor
if ($usuario_tipo == 'Professor') {
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        if (isset($_POST['acao_criar'])) {
            $titulo = $_POST['titulo'] ?? '';
            $descricao = $_POST['descricao'] ?? '';
            $prazo = $_POST['prazo'] ?? '';
            $turma = $_POST['turma'] ?? '';
            
            if (empty($titulo) || empty($descricao) || empty($prazo) || empty($turma)) {
                $erro = 'Por favor, preencha todos os campos.';
            } else {
                if (criarAtividade($titulo, $descricao, $prazo, $turma, $conexao)) {
                    $mensagem = 'Atividade criada com sucesso!';
                    $acao = '';
                } else {
                    $erro = 'Erro ao criar a atividade.';
                }
            }
        } elseif (isset($_POST['acao_atualizar'])) {
            $id = $_POST['id'] ?? '';
            $titulo = $_POST['titulo'] ?? '';
            $descricao = $_POST['descricao'] ?? '';
            $prazo = $_POST['prazo'] ?? '';
            $turma = $_POST['turma'] ?? '';
            
            if (empty($titulo) || empty($descricao) || empty($prazo) || empty($turma)) {
                $erro = 'Por favor, preencha todos os campos.';
            } else {
                if (atualizarAtividade($id, $titulo, $descricao, $prazo, $turma, $conexao)) {
                    $mensagem = 'Atividade atualizada com sucesso!';
                    $acao = '';
                } else {
                    $erro = 'Erro ao atualizar a atividade.';
                }
            }
        } elseif (isset($_POST['acao_deletar'])) {
            $id = $_POST['id'] ?? '';
            if (deletarAtividade($id, $conexao)) {
                $mensagem = 'Atividade deletada com sucesso!';
                $acao = '';
            } else {
                $erro = 'Erro ao deletar a atividade.';
            }
        }
    }
}

// Obter atividades
$atividades = listarAtividades($conexao);
$atividade_edicao = null;

if ($acao == 'editar' && isset($_GET['id'])) {
    $atividade_edicao = obterAtividade($_GET['id'], $conexao);
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atividades - Gestão Escolar</title>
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
                <a href="avisos.php" class="nav-link">Avisos</a>
                <a href="atividades.php" class="nav-link ativo">Atividades</a>
                <a href="logout.php" class="nav-link">Sair</a>
            </div>
        </nav>
        
        <div class="container-conteudo">
            <h1>Atividades</h1>
            
            <?php if (!empty($mensagem)): ?>
                <div class="mensagem-sucesso"><?php echo $mensagem; ?></div>
            <?php endif; ?>
            
            <?php if (!empty($erro)): ?>
                <div class="mensagem-erro"><?php echo $erro; ?></div>
            <?php endif; ?>
            
            <?php if ($usuario_tipo == 'Professor'): ?>
                <div class="box-acao">
                    <?php if ($acao == 'criar' || $acao == 'editar'): ?>
                        <h2><?php echo ($acao == 'criar') ? 'Criar Nova Atividade' : 'Editar Atividade'; ?></h2>
                        <form method="POST" action="">
                            <div class="grupo-formulario">
                                <label for="titulo">Título:</label>
                                <input type="text" id="titulo" name="titulo" value="<?php echo $atividade_edicao ? htmlspecialchars($atividade_edicao['titulo']) : ''; ?>" required>
                            </div>
                            
                            <div class="grupo-formulario">
                                <label for="descricao">Descrição:</label>
                                <textarea id="descricao" name="descricao" rows="5" required><?php echo $atividade_edicao ? htmlspecialchars($atividade_edicao['descricao']) : ''; ?></textarea>
                            </div>
                            
                            <div class="grupo-formulario">
                                <label for="prazo">Prazo:</label>
                                <input type="date" id="prazo" name="prazo" value="<?php echo $atividade_edicao ? $atividade_edicao['prazo'] : ''; ?>" required>
                            </div>
                            
                            <div class="grupo-formulario">
                                <label for="turma">Turma:</label>
                                <input type="text" id="turma" name="turma" placeholder="Ex: 1º Ano A" value="<?php echo $atividade_edicao ? htmlspecialchars($atividade_edicao['turma']) : ''; ?>" required>
                            </div>
                            
                            <button type="submit" name="<?php echo ($acao == 'criar') ? 'acao_criar' : 'acao_atualizar'; ?>" class="btn btn-primario">
                                <?php echo ($acao == 'criar') ? 'Criar Atividade' : 'Atualizar Atividade'; ?>
                            </button>
                            <?php if ($acao == 'editar'): ?>
                                <input type="hidden" name="id" value="<?php echo $atividade_edicao['id']; ?>">
                            <?php endif; ?>
                            <a href="atividades.php" class="btn btn-secundario">Cancelar</a>
                        </form>
                    <?php else: ?>
                        <a href="atividades.php?acao=criar" class="btn btn-primario">+ Criar Nova Atividade</a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
            
            <div class="box-lista">
                <h2>Lista de Atividades</h2>
                <?php if (count($atividades) > 0): ?>
                    <div class="lista-atividades">
                        <?php foreach ($atividades as $atividade): ?>
                            <div class="atividade-item">
                                <h3><?php echo htmlspecialchars($atividade['titulo']); ?></h3>
                                <p class="turma-atividade">Turma: <strong><?php echo htmlspecialchars($atividade['turma']); ?></strong></p>
                                <p class="prazo-atividade">Prazo: <strong><?php echo date('d/m/Y', strtotime($atividade['prazo'])); ?></strong></p>
                                <p><?php echo htmlspecialchars(substr($atividade['descricao'], 0, 150)) . '...'; ?></p>
                                
                                <?php if ($usuario_tipo == 'Professor'): ?>
                                    <div class="acoes-atividade">
                                        <a href="atividades.php?acao=editar&id=<?php echo $atividade['id']; ?>" class="btn btn-pequeno btn-editar">Editar</a>
                                        <form method="POST" action="" style="display:inline;">
                                            <input type="hidden" name="id" value="<?php echo $atividade['id']; ?>">
                                            <button type="submit" name="acao_deletar" class="btn btn-pequeno btn-deletar" onclick="return confirm('Tem certeza?');">Deletar</button>
                                        </form>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p>Nenhuma atividade disponível no momento.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>
