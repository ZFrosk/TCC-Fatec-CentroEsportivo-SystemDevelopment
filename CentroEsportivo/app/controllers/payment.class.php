<?php

// Importando as classes necessárias do Mercado Pago
use MercadoPago\MercadoPagoConfig;
use MercadoPago\Client\Preference\PreferenceClient;
use MercadoPago\Exceptions\MPApiException;

class Payment extends Controller
{
    // Exibe a página de confirmação do pedido
    public function index()
    {
        if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) 
        {
            redirect("shoppingCart");
            return;
        }

        $cartItems = $_SESSION['cart'] ?? [];
        $data['cart'] = $cartItems;
        $data['page_title'] = "Confirmar Pedido";

        // Calculamos o total
        $total = 0;
        foreach ($cartItems as $item) 
        {
            $total += $item['product_price'] * $item['product_quantity'];
        }

        $data['total'] = $total;

        // Buscamos o usuário logado para o header
        $data['user'] = $this->getLoggedInUser();


        $this->view("centro_esportivo/payment", $data);
    }

    

    // Processa o pagamento via Mercado Pago
    public function confirm()
    {
        $this->requireUserLogin();

        if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) 
        {
            redirect("shoppingCart");
            return;
        }

        // 1. PERSISTÊNCIA PRÉVIA 
        // Pedido é criado no meu banco SQL com status 'Pendente' ANTES
        // de iniciar o pagamento. Isso garante integridade dos dados."
        $orderDAO = $this->loadModel("orderDAO");
        $order_id = $orderDAO->createOrder($_SESSION['cart'], $this->currentUser);

        if (!$order_id) 
        {
            redirect("payment/error?msg=" . urlencode("Falha ao criar o pedido no banco de dados local."));
            return;
        }

        try 
        {
            // 2. CONFIGURAÇÃO DO SDK
            MercadoPagoConfig::setAccessToken(MP_ACCESS_TOKEN);

            $client = new PreferenceClient();
            $items = [];

            // 3. MAPEAMENTO DE DADOS
            // Transformo o meu array de carrinho no formato que o Mercado Pago exige
            foreach ($_SESSION['cart'] as $cartItem) 
            {
                $items[] = [
                    "title"       => $cartItem['product_name'],
                    "quantity"    => (int)$cartItem['product_quantity'],
                    "unit_price"  => (float)$cartItem['product_price'],
                    "currency_id" => "BRL"
                ];
            }

            // 4. CRIAÇÃO DA PREFERÊNCIA
            // Aqui eu gero o "Link de Pagamento"
            $preference = $client->create([
                "items" => $items,
                "payer" => [
                    "name"  => $this->currentUser->getUsername(),
                    "email" => $this->currentUser->getEmail(),
                ],
                // URLs de Retorno: Para onde o usuário volta depois de pagar
                "back_urls" => [
                    "success" => ROOT . "payment/success",
                    "failure" => ROOT . "payment/error",
                    "pending" => ROOT . "payment/pending"
                ],
                // "auto_return" => "approved", // Comentado para evitar erro em localhost
                "external_reference" => (string)$order_id
            ]);

            // 5. LIMPEZA E REDIRECIONAMENTO
            // Limpo o carrinho pois o pedido já foi gerado.
            unset($_SESSION['cart']);

            // Mando o usuário para o site seguro do Mercado Pago
            header("Location: " . $preference->init_point);
            exit();

        } 
        catch (MPApiException $e) 
        {
            // Captura erros específicos da API do Mercado Pago
            $response = $e->getApiResponse();
            $content = $response ? json_encode($response->getContent()) : 'Sem detalhes da API';
            
            $erroMsg = "Erro na API do Mercado Pago: " . $content;
            
            // Debug visual temporário (pode ser removido em produção)
            echo "<div style='background:#f8d7da; padding:20px; border:1px solid red; margin:20px;'>";
            echo "<h3>🛑 Erro no Mercado Pago</h3>";
            echo "<p><strong>Mensagem:</strong> " . $e->getMessage() . "</p>";
            echo "<strong>Detalhes da API:</strong><pre>" . $content . "</pre>";
            echo "</div>";
            die();

        } catch (\Exception $e) {
            // Captura erros genéricos
            $erroMsg = "Erro Genérico: " . $e->getMessage();
            redirect("payment/error?msg=" . urlencode($erroMsg));
        }
    }

    /**
     * Tela de sucesso (retorno do MP).
     */
    public function success()
    {
        $this->requireUserLogin();
        
        // Aqui você poderia atualizar o status do pedido no banco para 'pago'
        // baseado no $_GET['collection_status'] ou $_GET['payment_id']
        
        // Redireciona para a conta (como combinamos)
        redirect("account");
    }

    /**
     * Tela de pendente (retorno do MP).
     */
    public function pending()
    {
        $this->requireUserLogin();
        redirect("account");
    }

    /**
     * Tela de erro.
     */
    public function error() 
    {
        $data['page_title'] = "Erro no Pagamento";
        $data['error_message'] = urldecode($_GET['msg'] ?? "Ocorreu um erro desconhecido.");
        $data['user'] = $this->getLoggedInUser();
        
        $this->view("centro_esportivo/payment_error", $data); 
    }
}
?>