<?php
    require "../../autoload.php";

    // Instanciar um objeto da classe Editora (bean)
    $editora = new Editora();

    // Definir os valores dos atributos a partir dos dados do form
    $editora->setNome($_POST['nome']);
    $editora->setId($_POST['id']);

    // Instanciar um objetivo da classe EditorasDAO
    $dao = new EditorasDAO();

    // Invocar o método update da classe EditorasDAO
    $dao->update($editora);

    // Redirecionar para o index
    header('Location: index.php'); 
