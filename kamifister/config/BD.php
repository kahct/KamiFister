<?php

class BD {

    public static function getConexao() {

        $conn = new PDO(
            "mysql:host=localhost;dbname=kamifister;charset=utf8",
            "root",
            "root"
        );

        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        return $conn;
    }

}