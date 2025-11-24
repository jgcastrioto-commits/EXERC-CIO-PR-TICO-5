<?php

/* 
 cadastrar.php
 Esta e a pagina que vai receber o formulario e em seguida vai salvar o contato no banco 
 Aluno:Joao Gabriel Teixeira
 Matricula:202502518269
 Materia:analise e desemvolvimento de sistemas 
 Tipo:exercicio pratico 5(valendo 1 ponto extra)
 Objetivo:criar uma agenda de contatos

*/

include "conexao.php"; // vai estabeler a conexao que eu fiz 

// estou utilizando os mesmos dados que estao vindo do formulario

$nome       = $_POST['nome'];
$email      = $_POST['email'];
$telefone   = $_POST['telefone'];

// insert que eu montei para colocar no banco 
$sql = "INSERT INTO contatos (nome, email, telefone)         
        VALUES ('$nome', '$email' , '$telefone')";
        
// comando de execuçao 
if(mysqli_query($conexao, $sql)) {
   //funcionou! volte para a pagina principal
   header("location: index.php");
} else {
    // caso de algum erro, mostre para descobrir o que aconteceu 
    echo "Erro ao cadastrar: " . mysqli_error($conexao);
}
?>

