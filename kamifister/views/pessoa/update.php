<?php
    require "../../autoload.php";

    // Instanciar um objeto da classe Pessoa (bean)
    $pessoa = new Pessoa();

    // Definir os valores dos atributos a partir dos dados do form
    $pessoa->setNome($_POST['nome']);
    $pessoa->setTelefone($_POST['telefone']);
    $pessoa->setId($_POST['id']);

    // Instanciar um objetivo da classe PessoaeDAO
    $dao = new PessoaDAO();

    // Invocar o método update da classe PessoaDAO
    $dao->update($pessoa);

    // Redirecionar para o index
     header('Location: index.php'); 
