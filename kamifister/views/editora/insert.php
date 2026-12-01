<?php
    // Incluir o arquivo de autoload
    require "../../autoload.php";

    // Instanciar um objeto da classe Editora (bean)
    $editora = new Editora();

    //Definir os valores dos atributos a partir do form
    $editora->setNome($_POST['nome']);

    // Instanciar um objeto da classe EditorasDAO
    $dao = new EditorasDAO();

    // Invocar o método create
    $dao->create($editora);

    //Redirecdionar para o index (COMENTAR CASO NÃO FUNCIONE)
    header('Location: index.php');