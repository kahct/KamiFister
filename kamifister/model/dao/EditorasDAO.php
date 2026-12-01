<?php
    class EditorasDAO {

       public function create($editora) {
            try {
                $query = BD::getConexao()->prepare(
                    "INSERT INTO Editora (nome) 
                    VALUES (:n)"
                );
                $query->bindValue(':n', $editora->getNome(), PDO::PARAM_STR);

                if(!$query->execute()) {
                    print_r($query->errorInfo());
                }
            }
            catch(PDOException $e) {
                echo "Erro #1: " . $e->getMessage();
            }
        }

        
        public function read() {
            try {
                $query = BD::getConexao()->prepare("SELECT * FROM editora");
                

                if(!$query->execute()) {
                    print r($query->errorInfo());
                }

                $listaEditoras = array();
                    foreach($query->fetchAll(PDO::FETCH_ASSOC) as $linha) {
                        $editora = new Editora();
                        $editora->setId($linha['id_editora']);
                        $editora->setNome($linha['nome']);
                        array_push($listaEditoras, $editora);
                    }
                    
                    return $listaEditoras;
            
            } 
            catch(PDOException $e) {
                echo "Erro #2: " . $e->getMessage();
            }
 }

        public function find($id) {
            try {
                $query = BD::getConexao()->prepare(
                    "SELECT * FROM Editora WHERE id_editora = :i"
                );
                $query->bindValue(':i', $id, PDO::PARAM_INT);
                
                if(!$query->execute()) {
                    print_r($query->errorInfo());
                }

                if($linha = $query->fetch(PDO::FETCH_ASSOC)) {
                    $editora = new Editora(); // Classe bean
                    $editora->setId($linha['id_editora']);
                    $editora->setNome($linha['nome']);
                }
                
                return $editora;
            } 
            catch(PDOException $e) {
                echo "Erro #3: " . $e->getMessage();
            }            
        }

        public function update($editora) {
            try {
                $query = BD::getConexao()->prepare(
                    "UPDATE editora
                    SET nome = :n
                    WHERE id_editora = :i"
                );
                $query->bindValue(':n', $editora->getNome(), PDO::PARAM_STR);
                $query->bindValue(':i', $editora->getId(), PDO::PARAM_INT);

                if(!$query->execute()) {
                    print_r($query->errorInfo());
                }
            }
            catch(PDOException $e) {
                echo "Erro #4: " . $e->getMessage();
            }
        }

        public function destroy($id) {
            try {
                $query = BD::getConexao()->prepare(
                    "DELETE FROM editora
                    WHERE id_editora = :i"
                );                
                $query->bindValue(':i', $id, PDO::PARAM_INT);

                if(!$query->execute()) {
                    print_r($query->errorInfo());
                }
            }
            catch(PDOException $e) {
                echo "Erro #5: " . $e->getMessage();
            }
        }
    }