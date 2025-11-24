<?php
/* 
salvar-edicao.php
Responsável por salvar as alterações do contato
Aluno: João Gabriel Teixeira
Matrícula: 202502518269
*/

include "conexao.php";

// Recebe os dados do formulário
$id       = $_POST['id'] ?? '';
$nome     = $_POST['nome'] ?? '';
$email    = $_POST['email'] ?? '';
$telefone = $_POST['telefone'] ?? '';

// Protege contra SQL Injection (obrigatório!)
$nome     = mysqli_real_escape_string($conexao, $nome);
$email    = mysqli_real_escape_string($conexao, $email);
$telefone = mysqli_real_escape_string($conexao, $telefone);
$id       = (int)$id;

// Query corrigida
$sql = "UPDATE contatos SET 
        nome = '$nome', 
        email = '$email', 
        telefone = '$telefone' 
        WHERE id = $id";

// Executa e verifica
if (mysqli_query($conexao, $sql)) {
    // Redireciona para a página principal (funciona com porta 8080)
    header("Location: http://localhost:8080/agenda_contatos/index.php");
    exit();
} else {
    echo "Erro ao salvar edição: " . mysqli_error($conexao);
}

mysqli_close($conexao);
?>