<?php

/* 
 index.php
 Esta e a pagina principal da agenda de contatos
 Aluno:Joao Gabriel Teixeira
 Matricula:202502518269
 Materia:analise e desemvolvimento de sistemas 
 Tipo:exercicio pratico 5(valendo 1 ponto extra)
 Objetivo:criar uma agenda de contatos

*/

include "conexao.php"; // vai estabelecer a conexao com o banco

// utilizo o id que veio pela url 

$id = $_GET['id'];

// esse e o comando responsavel por excluir o contato 
$sql = "DELETE FROM contatos WHERE id =  $id";

// uso do delete 
if(mysqli_query($conexao, $sql)) {
    // deu certo > retorne paara a lista
    header('location: index.php');
} else {
  echo "erro ao excluir: " . mysqli_erro($conexao);
}
?>