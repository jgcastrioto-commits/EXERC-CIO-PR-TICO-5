<?php

/*  editar.php
 pagina responsavel por abrir o formulario ja preenchido para a ediçao de um contato 
 Aluno:Joao Gabriel Teixeira
 Matricula:202502518269
 Materia:analise e desemvolvimento de sistemas 
 Tipo:exercicio pratico 5(valendo 1 ponto extra)
 Objetivo:criar uma agenda de contatos

*/

include "conexao.php"; //  conexao com o banco 

// uso o id que me foi fornecido pela URL
$id = $_GET['id'];

// utilizando o banco para buscar o contato

$sql = "select * from contatos where id = $id";
$resultado = mysqli_query($conexao, $sql);
$contato = mysqli_fetch_assoc($resultado);
?>

<!DOCTYPE html>
<html lang="pt br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>editar contato - Joao Gabriel Teixeira</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Editar Contato</h1>

        <form action="salvar-edicao.php" method="post"> 
            <input type="hidden" name="id" value="<?php echo $contato['id']; ?> ">

            <label>Nome</label>
            <input type="text" name="nome" value="<?php echo $contato['nome']; ?> "required>

            <label>E-mail</label>
            <input type="email" name="email" value="<?php echo $contato['email']; ?> "required>

            <label>telefone</label>
            <input type="text" name="telefone" value="<?php echo $contato['telefone'] ?> "required>

            <button type="submit">Salvar Alterações </button>
            <a href="index.php">voltar</a>
         </form>
</div> 
</body>
</html>

