<?php

	class App 
	{
		// Guarda o nome do controller a ser chamado
		private $controller = "home";

		// Guarda o método (função) do controller a ser chamado
		private $method = "index";

		// Guarda eventuais parâmetros extras da URL
		private $params = [];

		public function __construct()
		{
			// 1. Quebra a URL
			$url = $this->splitURL();

			// 2. VERIFICA O CONTROLLER
        	// Se a URL for /login, ele procura o arquivo "login.class.php"
			if (file_exists("../app/controllers/" . strtolower($url[0]) . ".class.php"))
			{
				$this->controller = strtolower($url[0]);
				unset($url[0]); // Tira da lista para sobrar apenas o método e os parâmetros
			}

			// Inclui o arquivo do controller
			require "../app/controllers/" . $this->controller . ".class.php";

			// Instancia: $this->controller = new Login();
			$this->controller = new $this->controller;

			
			// 3. VERIFICA O MÉTODO
        	// Se a URL for /login/entrar, ele verifica se existe "function entrar()"
			if (isset($url[1]))
			{
				if (method_exists($this->controller, $url[1]))
				{
					$this->method = $url[1];
					unset($url[1]); 
				}
			}

			// 4. PARÂMETROS
        	// O que sobrou na URL vira parâmetro (ex: o ID do produto)
			$this->params = array_values($url);

			// 5. CHAMADA DO MÉTODO
        	// Chama o método da classe passando os parâmetros.
			call_user_func_array([$this->controller, $this->method], $this->params);
		}

		
		// Função que quebra a URL digitada em partes
		private function splitURL()
		{
			// Limpa a URL de caracteres perigosos e divide nas barras "/"
			$url = isset($_GET['url']) ? $_GET['url'] : "home";

			return explode("/", filter_var(trim($url, "/"), FILTER_SANITIZE_URL));
		}
	}
?>
