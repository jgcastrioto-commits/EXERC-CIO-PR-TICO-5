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

include "conexao.php";  // puxa a conexão que eu fiz
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agenda</title>
    <link rel="stylesheet" href="style.css"> <!-- meu css -->  
</head>
<body>
    <div class = "container">
    <h1>Minha Agenda de Contatos - Joao Gabriel Teixeira</h1>

<!-- formulario de cadastro para novos contatos -->
    <div class = "formulario">
        <h2>novos contatos</h2>
        <form action="cadastrar.php" method="post">
            <input type="text" name="nome" placeholder="Nome completo" required>
            <input type="email" name="email" placeholder="E-mail" required>
            <input type="text" name="telefone" placeholder= "Telefone (99) 99999-9999" required>
            <button type="submit">cadastrar</button>
        </form>
    </div>

    <h2>lista de contatos </h2>

    <?php
    //aqui estao todos os contatos odernado pelos nomes 
    $sql = "SELECT * FROM contatos ORDER BY nome";
    $resultado = mysqli_query($conexao, $sql);
    ?>
    
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nome</th>
                <th>E-mail</th>
                <th>telefone</th>
                <th>Ações</th>
</tr>
        </thead>
        <tbody>
            <?php
            if(mysqli_num_rows($resultado)) {
                while ($linha = mysqli_fetch_assoc($resultado)) {
                echo "<tr>";
                    echo "<td>" . $linha["id"] . "</td>";
                    echo "<td>" . htmlspecialchars($linha["nome"]) . "</td>";
                    echo "<td>" . htmlspecialchars($linha["email"]) . "</td>";
                    echo "<td>" . htmlspecialchars($linha["telefone"]) . "</td>";
                    echo "<td class='acoes'>";
                    echo "    <a href='editar.php?id=" . $linha['id'] . "' class='btn editar'>Editar</a>";
                    echo "    <a href='excluir.php?id=" . $linha['id'] . "' class='btn excluir' onclick='return confirm(\"Tem certeza que deseja excluir o contato " . htmlspecialchars($linha['nome']) . "?\")'>Excluir</a>";
                    echo "</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='5'>Contato ainda nao foi cadastrado! </td></tr>";
            }
            ?>
        </body>
    </table>

    <footer>
        <p>Esta agenda foi desenvolvida por João Gabriel Teixeira &copy; 2025 - Exercício Prático 5</p>
        </footer>
    </div>

    <script src="script.js"></script>
    </body>
    </html>


