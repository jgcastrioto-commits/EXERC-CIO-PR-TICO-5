// script.js
//aqui esta o css da minha pagina esta e a parte visual da pagina
//Esta e a pagina principal da agenda de contatos
//Aluno:Joao Gabriel Teixeira
//Matricula:202502518269
//Materia:analise e desemvolvimento de sistemas 
//Tipo:exercicio pratico 5(valendo 1 ponto extra)
//Objetivo:criar uma agenda de contatos
//validacao que eu fix para a agenda

document. querySelector('form').onsubmit = function() {
    let nome = document. querySelector('input[name="nome"]').value.trim();
    let email = document. querySelector('input[name="email"]').value.trim();
    let tel = document. querySelector('input[name="telefone"]').value.trim();

    if(nome == "" || email == ""|| tel == "")  {
        alert('preencher todos os campos');
        return false;
        }
};

    











