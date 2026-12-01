<?php
    // Incluir o arquivo de autoload
    require "../../autoload.php";

    // Instanciar um objeto da classe Autor (bean)
    $autor = new Autor();

    //Definir os valores dos atributos a partir do form
    $autor->setNome($_POST['nome']);
    $autor->setNacionalidade($_POST['nacionalidade']);

    // Instanciar um objeto da classe AutorDAO
    $dao = new AutorDAO();

    // Invocar o método create
    $dao->create($autor);

    //Redirecdionar para o index (COMENTAR CASO NÃO FUNCIONE)
    header('Location: index.php');