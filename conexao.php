<?php

/* 
 conexao.php
 Este e o arquivo que esta responsavel por fazer a coneção com o Mysql
 Aluno:Joao Gabriel Teixeira
 Matricula:202502518269
 Materia:analise e desemvolvimento de sistemas 
 Tipo:exercicio pratico 5(valendo 1 ponto extra)
 Objetivo:criar uma agenda de contatos

*/

$host = "localhost";   // servidor do xampp
$user = "root";        // usuario vazio 
$pass = "";          //senha(vazio esta no mesmo padrao do xampp)
$dbname = "agenda"; // nome do meu que eu crie no phpmyadmin

// linha de conexao
$conexao = mysqli_connect($host, $user, $pass, $dbname);

// testei com o mysqli_connect($host, $user, $pass, $dbname);

// caso de erro quero me mostre 
if (!$conexao) {
    die("esta coneção apresenta erro: " . mysqli_connect_error());
}

// para aceitar coloque letras e acento
 mysqli_query ($conexao, "SET NAMES 'utf8mb4'");

 // teste para ver se foi conectado 
 // echo "Conectado no banco agenda!";

?>