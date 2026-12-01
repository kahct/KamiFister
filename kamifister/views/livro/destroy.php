<?php
    require "../../autoload.php";
    $id = $_GET['id'];

    // Instanciar um objeto da classe livroDAO
    $dao = new LivroDAO();
    $dao->destroy($id);

    // Redirecionar para o index 
    header('Location: index.php');