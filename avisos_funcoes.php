<?php
// Arquivo: avisos_funcoes.php
// Funções para gerenciar avisos

// Função para listar todos os avisos
function listarAvisos($conexao) {
    $sql = "SELECT * FROM avisos ORDER BY data_publicacao DESC";
    $resultado = $conexao->query($sql);
    
    $avisos = [];
    if ($resultado->num_rows > 0) {
        while ($row = $resultado->fetch_assoc()) {
            $avisos[] = $row;
        }
    }
    return $avisos;
}

// Função para obter um aviso específico
function obterAviso($id, $conexao) {
    $stmt = $conexao->prepare("SELECT * FROM avisos WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $resultado = $stmt->get_result();
    
    if ($resultado->num_rows > 0) {
        return $resultado->fetch_assoc();
    }
    return null;
}

// Função para criar novo aviso
function criarAviso($titulo, $descricao, $conexao) {
    $stmt = $conexao->prepare("INSERT INTO avisos (titulo, descricao, data_publicacao) VALUES (?, ?, NOW())");
    $stmt->bind_param("ss", $titulo, $descricao);
    
    if ($stmt->execute()) {
        return true;
    }
    return false;
}

// Função para atualizar aviso
function atualizarAviso($id, $titulo, $descricao, $conexao) {
    $stmt = $conexao->prepare("UPDATE avisos SET titulo = ?, descricao = ? WHERE id = ?");
    $stmt->bind_param("ssi", $titulo, $descricao, $id);
    
    if ($stmt->execute()) {
        return true;
    }
    return false;
}

// Função para deletar aviso
function deletarAviso($id, $conexao) {
    $stmt = $conexao->prepare("DELETE FROM avisos WHERE id = ?");
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        return true;
    }
    return false;
}
?>
