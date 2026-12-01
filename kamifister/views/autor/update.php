<?php
    require "../../autoload.php";

    // Instanciar um objeto da classe Autor (bean)
    $autor = new Autor();

    // Definir os valores dos atributos a partir dos dados do form
    $autor->setNome($_POST['nome']);
    $autor->setNacionalidade($_POST['nacionalidade']);
    $autor->setId($_POST['id']);

    // Instanciar um objetivo da classe AutorDAO
    $dao = new AutorDAO();

    // Invocar o método update da classe AutorDAO
    $dao->update($autor);

    // Redirecionar para o index
    header('Location: index.php'); 