<?php
    require "../../autoload.php";
    $id = $_GET['id'];

    // Instanciar um objeto da classe AutorDAO
    $dao = new AutorDAO();
    $dao->destroy($id);

    // Redirecionar para o index 
    header('Location: index.php');