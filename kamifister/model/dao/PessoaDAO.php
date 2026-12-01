<?php
    class PessoaDAO {
        public function create($pessoa) {
            try {
                $query = BD::getConexao() ->prepare(
                    "INSERT INTO Pessoa(nome, telefone) VALUES(:n, :t)"
                );
                $query->bindValue(':n', $pessoa->getNome(), PDO::PARAM_STR);
                $query->bindValue(':t', $pessoa->getTelefone(), PDO::PARAM_STR);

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
                $query = BD::getConexao()->prepare("SELECT * FROM pessoa");
                

                if(!$query->execute()) {
                    print_r($query->errorInfo());
                }

                $listaPessoas = array();
                    foreach($query->fetchAll(PDO::FETCH_ASSOC) as $linha) {
                        $pessoa = new Pessoa();
                        $pessoa->setId($linha['id_pessoa']);
                        $pessoa->setNome($linha['nome']);
                        $pessoa->setTelefone($linha['telefone']);

                        array_push($listaPessoas, $pessoa);
                    }
                
                    return $listaPessoas;
            
            } 
            catch(PDOException $e) {
                echo "Erro #2: " . $e->getMessage();
            }
        }

        public function find($id) {
            try {
                $query = BD::getConexao()->prepare(
                    "SELECT * FROM pessoa WHERE id_pessoa = :i"
                    );
                $query->bindValue(':i', $id, PDO::PARAM_INT);

                if(!$query->execute()) {
                    print_r($query->errorInfo());
                }

                if($linha = $query->fetch(PDO::FETCH_ASSOC)) {
                    $pessoa = new Pessoa();
                    $pessoa->setId($linha['id_pessoa']);
                    $pessoa->setNome($linha['nome']);
                    $pessoa->setTelefone($linha['telefone']);
                }
                
                return $pessoa;
            } 
            catch(PDOException $e) {
                echo "Erro #3: " . $e->getMessage();
            }
        }

        public function update($pessoa) {
            try {
                $query = BD::getConexao()->prepare(
                    "UPDATE Pessoa
                    SET nome = :n, telefone = :t
                    WHERE id_pessoa = :i"
                );
                $query->bindValue(':n', $pessoa->getNome(), PDO::PARAM_STR);
                $query->bindValue(':t', $pessoa->getTelefone(), PDO::PARAM_STR);
                $query->bindValue(':i', $pessoa->getId(), PDO::PARAM_INT);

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
                    "DELETE FROM Pessoa
                    WHERE id_pessoa = :i"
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