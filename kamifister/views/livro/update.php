<?php
    require "../../autoload.php";

    // Instanciar um objeto da classe livro (bean)
    $livro = new Livro();

    // Definir os valores dos atributos a partir dos dados do form
    $livro->setTitulo($_POST['titulo']);
     // Instanciar um objeto da editora
    $editora = new Editora();
    $editora->setId($_POST['id_editora']);

    // Definir a editora no filme
    $livro->setEditora($editora);
    $livro->setId($_POST['id']);

    // Instanciar um objetivo da classe livroDAO
    $dao = new LivroDAO();

    // Invocar o método update da classe livroDAO
    $dao->update($livro);

    // Redirecionar para o index
    header('Location: index.php'); 