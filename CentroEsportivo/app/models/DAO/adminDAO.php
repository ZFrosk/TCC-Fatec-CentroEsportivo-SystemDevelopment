<?php

    namespace App\Models\DAO;

    require_once(__DIR__ . '/../Entitys/Admin.php');

    use App\Core\Database;
    use App\Models\Entitys\Admin;

    class AdminDAO
    {
        private Database $db;

        // Construtor para inicializar a conexão com o banco de dados
        public function __construct()
        {
            $this->db = new Database();
        }



        /*
            Busca um admin pelo e-mail e verifica sua senha.
            Retorna o objeto Admin em caso de sucesso, ou null se as credenciais forem inválidas.
        */
        public function findByCredentials(string $email, string $rawPassword): ?Admin
        {
            $query = "SELECT * FROM admins WHERE admin_email = :email LIMIT 1";
            $result = $this->db->read($query, ['email' => $email]);

            if ($result && is_array($result)) 
            {
                $admin = $this->createAdminFromRow($result[0]);

                if (password_verify($rawPassword, $admin->getAdminPassword())) 
                {
                    return $admin; // Retorna o objeto Admin.
                }
            }

            return null; // Falha na autenticação.
        }



        /*
            Atualiza a senha do Admin no banco de dados.
            A senha é hasheada de forma segura.
         */
        public function updatePassword(int $adminId, string $newHashedPassword): bool
        {

            $query = "UPDATE admins SET admin_password = :password WHERE admin_id = :id";
            
            // O parâmetro :password agora recebe a senha que já veio hasheada
            $params = [
                'password' => $newHashedPassword,
                'id'       => $adminId
            ];

            return $this->db->write($query, $params);
        }
        


        /*
            Busca um administrador pelo seu ID. Utilizado para carregar dados do admin logado.
        */
        public function findById(int $adminId): ?Admin
        {
            $query = "SELECT * FROM admins WHERE admin_id = :id LIMIT 1";
            $result = $this->db->read($query, ['id' => $adminId]);

            return ($result && isset($result[0])) ? $this->createAdminFromRow($result[0]) : null;
        }



        /*
            Método privado para montar um objeto Admin a partir de uma linha do banco. 
        */
        private function createAdminFromRow($row): Admin
        {
            return new Admin(
                admin_id: $row->admin_id,
                admin_name: $row->admin_name,
                admin_email: $row->admin_email,
                admin_password: $row->admin_password // Trazemos o hash para verificação
            );
        }

    }
?>