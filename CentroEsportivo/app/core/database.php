<?php

    namespace App\Core;

    use PDO;
    use PDOException;

    class Database
    {
        // Conexão via PDO (PHP Data Objects)
        public function db_connect()
        {
            try 
            {
                $string = DB_TYPE . ":host=" . DB_HOST . ";dbname=" . DB_NAME . ";";
                $pdo = new PDO($string, DB_USER, DB_PASS);

                // Garante que erros de SQL parem o código e mostrem o erro no debug.
                $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

                return $pdo;

            } 
            catch (PDOException $e) 
            {
                die($e->getMessage());
            }
        }


        
        // Leitura segura do dados do banco
        public function read($query, $data = [])
        {
            $DB = $this->db_connect();
            $stm = $DB->prepare($query);
            $check = $stm->execute($data);

            if ($check) 
            {
                $result = $stm->fetchAll(PDO::FETCH_OBJ);
                if (is_array($result) && count($result) > 0) 
                {
                    return $result;
                }
            }

            return false;
        }

        // Método para escrever dados no banco
        public function write($query, $data = [])
        {
            $DB = $this->db_connect();
            $stm = $DB->prepare($query);

            if (count($data) == 0) 
            {
                $stm = $DB->query($query);
                $check = $stm ? 1 : 0;
            } 
            else 
            {
                $check = $stm->execute($data);
            }

            return $check ? true : false;
        }
        
        // Método para inserir dados no banco e retornar o ID inserido
        public function insert($query, $data = [])
        {
            $DB = $this->db_connect();
            $stm = $DB->prepare($query);

            try 
            {
                $check = $stm->execute($data);
                if ($check) 
                {
                    return $DB->lastInsertId();
                }
            } 
            catch (PDOException $e) 
            {
                echo "<h1>Erro no Banco de Dados ao Inserir!</h1>";
                echo "<p><b>Query SQL:</b> " . htmlspecialchars($query) . "</p>";
                echo "<p><b>Erro Específico:</b> " . $e->getMessage() . "</p>";
                echo "<pre><b>Dados enviados:</b> ";
                print_r($data);
                echo "</pre>";
                die();
            }

            return false;
        }
    }
?>