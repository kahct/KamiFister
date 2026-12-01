<?php
    // Incluir o arquivo de autoload
    require "../../autoload.php";

    // Instanciar um objeto da classe livro (bean)
    $livro = new Livro();

    // Definir os valores dos atributos a partir do form
    $livro->setTitulo($_POST['titulo']);

     // Instanciar um objeto da editora
    $editora = new Editora();
    $editora->setId($_POST['id_editora']);

    // Definir a editora no filme
    $livro->setEditora($editora);

    // Instanciar um objeto da classe livroDAO
    $dao = new LivroDAO();

    // Invocar o método create
    $dao->create($livro);

    // Redirecionar para o index
    header('Location: index.php');
    //exit;