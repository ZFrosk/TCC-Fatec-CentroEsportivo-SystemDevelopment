<?php

    // Usa as classes da biblioteca do Google instalada via Composer 
    use Google\Client as GoogleClient;
    use Google\Service\Oauth2 as GoogleServiceOauth2;

    // Garante que a entidade User esteja disponível
    require_once '../app/models/Entitys/User.php';

    class Logingoogle extends Controller
    {
        private $client;

        // Construtor para inicializar o cliente do Google
        public function __construct()
        {
            // Inicializa o cliente do Google com as constantes do config.php
            $this->client = new GoogleClient();
            $this->client->setClientId(GOOGLE_CLIENT_ID);
            $this->client->setClientSecret(GOOGLE_CLIENT_SECRET);
            $this->client->setRedirectUri(GOOGLE_REDIRECT_URL);
            $this->client->addScope("email");
            $this->client->addScope("profile");
        }


        // Inicia o processo de login com o Google
        public function login()
        {
            $authUrl = $this->client->createAuthUrl();

            // Redireciona o usuário para o Google
            header('Location: ' . filter_var($authUrl, FILTER_SANITIZE_URL));
            exit;
        }


        
        
        // Callback do Google após o login
        public function callback()
        {
            // 1. O Google envia um código na URL (?code=xyz...)
            // Se o Google retornou um código, o login foi bem-sucedido
            if (isset($_GET['code'])) 
            {
                
                // 2. O código é público (está na URL), mas o Token é secreto.
                // Troca o código temporário por um token de acesso real
                $token = $this->client->fetchAccessTokenWithAuthCode($_GET['code']);
                
                // Verifica se não houve erro na troca do token
                if(!isset($token['error']))
                {
                    
                    // Configura o token no cliente
                    $this->client->setAccessToken($token['access_token']);

                    // 3. Obtendo os dados
                    // Obtém os dados do perfil do usuário no Google
                    $google_oauth = new GoogleServiceOauth2($this->client);
                    $google_account_info = $google_oauth->userinfo->get();

                    // Verifica se esse usuário já existe no banco ou precisará criar um novo
                    $userDAO = $this->loadModel("UserDAO");
                    
                    // O método checkGoogleUser deve existir no UserDAO
                    $user = $userDAO->checkGoogleUser($google_account_info);

                    if ($user) 
                    {
                        // Login Sucesso! Cria a sessão como fazemos no login normal
                        $_SESSION['user_id'] = $user->getUserId();

                        // Redireciona para a área do usuário
                        header("Location: " . ROOT . "account");
                        exit;
                    }
                }
            }
            
            // Se algo falhou, redireciona para o login com erro
            header("Location: " . ROOT . "user/login?error=Falha no login com Google");
            exit;
        }
    }
?>