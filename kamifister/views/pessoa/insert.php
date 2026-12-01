<?php
    // Incluir o arquivo de autoload
    require "../../autoload.php";

    // Instanciar um objeto da classe Pessoa (bean)
    $pessoa = new Pessoa();

    //Definir os valores dos atributos a partir do form
    $pessoa->setNome($_POST['nome']);
    $pessoa->setTelefone($_POST['telefone']);

    // Instanciar um objeto da classe PessoaDAO
    $dao = new PessoaDAO();

    // Invocar o método create
    $dao->create($pessoa);

    //Redirecdionar para o index (COMENTAR CASO NÃO FUNCIONE)
    header('Location: index.php');