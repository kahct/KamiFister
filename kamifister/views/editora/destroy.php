<?php
    require "../../autoload.php";
    $id = $_GET['id'];

    // Instanciar um objeto da classe EditorasDAO
    $dao = new EditorasDAO();
    $dao->destroy($id);

    // Redirecionar para o index 
    header('Location: index.php');