<?php
    class Livro {
        // Atributos
        private $id;
        private $titulo;
        private $editora;

        // Métodos de encapsulamento (getters e setters)
        public function getId() {
            return $this->id;
        }

        public function setId($id) {
            $this->id = $id;
        }

        public function getTitulo() {
            return $this->titulo;
        }

        public function setTitulo($titulo) {
            $this->titulo = $titulo;
        }

        public function getEditora() {
            return $this->editora;
        }

        public function setEditora($editora) {
            $this->editora = $editora;
        }
    }
