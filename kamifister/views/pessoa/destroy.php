<?php
    require "../../autoload.php";
    $id = $_GET['id'];

    // Instanciar um objeto da classe PessoaDAO
    $dao = new PessoaDAO();
    $dao->destroy($id);

    // Redirecionar para o index 
    header('Location: index.php');