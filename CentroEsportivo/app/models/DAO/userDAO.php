<?php

    namespace App\Models\DAO;

    require_once(__DIR__ . '/../Entitys/User.php');

    use App\Models\Entitys\User;
    use App\Core\Database;

    class UserDAO
    {
        private Database $db;

        public function __construct()
        {
            $this->db = new Database();
        }

        /*
            Busca um usuário pelo username e verifica sua senha, realizando o Login.
            Retorna o objeto User em caso de sucesso, ou null se as credenciais forem inválidas.
         */
        public function findByCredentials(string $username, string $rawPassword): ?User
        {
            $query = "SELECT * FROM users WHERE username = :username LIMIT 1";

            $result = $this->db->read($query, ['username' => $username]);

            if ($result && is_array($result)) 
            {
                $user = $this->createUserFromRow($result[0]);

                // Verifica se a senha fornecida corresponde à senha hasheada no banco.
                if (password_verify($rawPassword, $user->getPassword())) 
                {
                    return $user; // Retorna o objeto User.
                }
            }

            return null; // Falha na autenticação.
        }



        /*
            Cria um novo usuário no banco de dados.
            Recebe um objeto User já populado.
            Retorna true em caso de sucesso, false se já existir ou houver erro.
         */
        public function create(User $user): bool
        {
            if ($this->findByEmail($user->getEmail())) 
            {
                return false; 
            }
            if ($this->findByUsername($user->getUsername())) 
            {
                return false;
            }

            $params = [
                'username'    => $user->getUsername(),
                'password'    => $user->getPassword(), 
                'email'       => $user->getEmail(),
                'url_address' => $user->getUrlAddress(),
                'date'        => $user->getDate()
            ];

            $query = "INSERT INTO users (username, password, email, url_address, date) 
                    VALUES (:username, :password, :email, :url_address, :date)";
            
            return $this->db->write($query, $params);
        }


        /*
            Atualiza a senha de um usuário.
            Recebe o ID do usuário e a nova senha já hasheada.
            Retorna true em caso de sucesso, false em caso de falha.
         */
        public function updatePassword(int $userId, string $newHashedPassword): bool
        {
            $query = "UPDATE users SET password = :password WHERE user_id = :user_id";
            
            $params = [
                'password' => $newHashedPassword,
                'user_id'  => $userId
            ];

            return $this->db->write($query, $params);
        }
        


        /*
            Busca um usuário pelo ID.
            Método será usado para buscar o usuário logado.
        */
        public function findById(int $userId): ?User
        {
            $query = "SELECT * FROM users WHERE user_id = :user_id LIMIT 1";
            $result = $this->db->read($query, ['user_id' => $userId]);

            return ($result && isset($result[0])) ? $this->createUserFromRow($result[0]) : null;
        }



        /*
            Busca um usuário pelo username.
            Usado para evitar duplicidade de usernames no cadastro.
        */
        public function findByUsername(string $username): ?User 
        {
            $query = "SELECT * FROM users WHERE username = :username LIMIT 1";
            $result = $this->db->read($query, ['username' => $username]);
            return ($result && isset($result[0])) ? $this->createUserFromRow($result[0]) : null;
        }



        /*
            Busca um usuário pelo email.
            Usado para evitar duplicidade de emails no cadastro.
        */
        public function findByEmail(string $email): ?User
        {
            $query = "SELECT * FROM users WHERE email = :email LIMIT 1";
            $result = $this->db->read($query, ['email' => $email]);
            return ($result && isset($result[0])) ? $this->createUserFromRow($result[0]) : null;
        }



        /**
         * Verifica se existe um usuário com o UID do Google.
         * Se existir, retorna o usuário.
         * Se não, CRIA um novo usuário e retorna ele.
         */
        public function checkGoogleUser($userInfo): ?User
        {
            // 1. Tenta encontrar pelo ID único do Google (oauth_uid)
            $query = "SELECT * FROM users WHERE oauth_uid = :uid AND oauth_provider = 'google' LIMIT 1";
            $result = $this->db->read($query, ['uid' => $userInfo->id]);

            if ($result && is_array($result)) 
            {
                // Usuário JÁ EXISTE: Retorna o objeto User preenchido
                return $this->createUserFromRow($result[0]);
            } 
            else 
            {
                // 2. Usuário NÃO EXISTE pelo ID do Google.
                // Vamos verificar se já existe um usuário com esse E-MAIL.
                // Isso evita criar contas duplicadas se a pessoa já se cadastrou com o mesmo email.
                $existingUser = $this->findByEmail($userInfo->email);
                
                if ($existingUser) 
                {
                    // O e-mail já existe. Vamos "Vincular" a conta Google a este usuário existente.
                    $queryUpdate = "UPDATE users SET oauth_provider = 'google', oauth_uid = :uid, picture = :pic WHERE email = :email";
                    $this->db->write($queryUpdate, [
                        'uid'   => $userInfo->id,
                        'pic'   => $userInfo->picture,
                        'email' => $userInfo->email
                    ]);
                    
                    // Retorna o usuário existente atualizado
                    return $this->findByEmail($userInfo->email);
                } 
                else 
                {
                    // 3. Usuário TOTALMENTE NOVO.
                    $queryInsert = "INSERT INTO users (username, email, oauth_provider, oauth_uid, picture, url_address, date) 
                                    VALUES (:name, :email, 'google', :uid, :pic, :url, :date)";
                    
                    // Gera uma url aleatória para o usuário (usando sua função auxiliar)
                    $url_address = get_random_string_max(60); 

                    $params = [
                        'name'  => $userInfo->name,
                        'email' => $userInfo->email,
                        'uid'   => $userInfo->id,
                        'pic'   => $userInfo->picture,
                        'url'   => $url_address,
                        'date'  => date("Y-m-d H:i:s")
                    ];

                    if ($this->db->write($queryInsert, $params)) {
                        // Se inseriu com sucesso, busca e retorna o novo usuário
                        return $this->findByEmail($userInfo->email);
                    }
                }
            }

            return null;
        }

        
        /*
            Método privado para montar um objeto User a partir de uma linha do banco.
        */
        private function createUserFromRow($row): User
        {
            return new User(
                user_id: $row->user_id,
                url_address: $row->url_address,
                username: $row->username,
                email: $row->email,
                password: $row->password, // Pode vir null do banco, não necessariamente o usuário do Google terá senha.
                date: $row->date,
                oauth_provider: $row->oauth_provider ?? null,
                oauth_uid: $row->oauth_uid ?? null,
                picture: $row->picture ?? null
            );
        }
        
    }
?>