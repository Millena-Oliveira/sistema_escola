<?php
// Arquivo: atividades_funcoes.php
// Funções para gerenciar atividades

// Função para listar todas as atividades
function listarAtividades($conexao) {
    $sql = "SELECT * FROM atividades ORDER BY prazo ASC";
    $resultado = $conexao->query($sql);
    
    $atividades = [];
    if ($resultado->num_rows > 0) {
        while ($row = $resultado->fetch_assoc()) {
            $atividades[] = $row;
        }
    }
    return $atividades;
}

// Função para obter uma atividade específica
function obterAtividade($id, $conexao) {
    $stmt = $conexao->prepare("SELECT * FROM atividades WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $resultado = $stmt->get_result();
    
    if ($resultado->num_rows > 0) {
        return $resultado->fetch_assoc();
    }
    return null;
}

// Função para criar nova atividade
function criarAtividade($titulo, $descricao, $prazo, $turma, $conexao) {
    $stmt = $conexao->prepare("INSERT INTO atividades (titulo, descricao, prazo, turma) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $titulo, $descricao, $prazo, $turma);
    
    if ($stmt->execute()) {
        return true;
    }
    return false;
}

// Função para atualizar atividade
function atualizarAtividade($id, $titulo, $descricao, $prazo, $turma, $conexao) {
    $stmt = $conexao->prepare("UPDATE atividades SET titulo = ?, descricao = ?, prazo = ?, turma = ? WHERE id = ?");
    $stmt->bind_param("ssssi", $titulo, $descricao, $prazo, $turma, $id);
    
    if ($stmt->execute()) {
        return true;
    }
    return false;
}

// Função para deletar atividade
function deletarAtividade($id, $conexao) {
    $stmt = $conexao->prepare("DELETE FROM atividades WHERE id = ?");
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        return true;
    }
    return false;
}

// Função para listar atividades por turma
function listarAtividadesPorTurma($turma, $conexao) {
    $stmt = $conexao->prepare("SELECT * FROM atividades WHERE turma = ? ORDER BY prazo ASC");
    $stmt->bind_param("s", $turma);
    $stmt->execute();
    $resultado = $stmt->get_result();
    
    $atividades = [];
    if ($resultado->num_rows > 0) {
        while ($row = $resultado->fetch_assoc()) {
            $atividades[] = $row;
        }
    }
    return $atividades;
}
?>
