<?php

// Importa as classes do PHPMailer
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require_once '../app/models/Entitys/User.php';

class Contact extends Controller
{
    // Exibe o formulário de contato e processa o envio
    public function index()
    {
        $data['page_title'] = "Contato";

        // 1. Busca dados do usuário logado para o Header
        $data['user'] = $this->getLoggedInUser();

        // 2. Lógica de Processamento do Formulário
        if ($_SERVER['REQUEST_METHOD'] === 'POST') 
        {
            
            // Coleta e limpa os dados, removendo espaços extras
            $name    = trim($_POST['name'] ?? '');
            $email   = trim($_POST['email'] ?? '');
            $subject = trim($_POST['subject'] ?? '');
            $message = trim($_POST['message'] ?? '');

            // Validação no Backend, garantindo que todos os campos foram preenchidos
            if (empty($name) || empty($email) || empty($subject) || empty($message)) 
            {
                $data['error'] = "Por favor, preencha todos os campos.";
                
                // Sticky Forms
                // Devolve o que o usuário digitou para não limpar o formulário
                $data['old_name']    = $name;
                $data['old_email']   = $email;
                $data['old_subject'] = $subject;
                $data['old_message'] = $message;

            } 
            else 
            {
                // TENTA ENVIAR O E-MAIL COM PHPMAILER
                if ($this->sendEmail($name, $email, $subject, $message)) 
                {
                    // SUCESSO!
                    $_SESSION['flash_success'] = "Mensagem enviada com sucesso! Entraremos em contato em breve.";
                    redirect("contact");
                    return;
                } 
                else 
                {
                    // ERRO NO ENVIO
                    $data['error'] = "Erro ao enviar e-mail. Verifique sua conexão ou tente mais tarde.";

                    // Mantém os dados mesmo em erro de servidor
                    $data['old_name']    = $name;
                    $data['old_email']   = $email;
                    $data['old_subject'] = $subject;
                    $data['old_message'] = $message;
                }
            }
        }

        // Carrega a view
        $this->view("centro_esportivo/contact", $data);
    }

    // Função auxiliar para enviar e-mail usando PHPMailer
    private function sendEmail($name, $fromEmail, $subject, $messageBody)
    {
        // Cria uma nova instância do PHPMailer
        $mail = new PHPMailer(true);

        try 
        {
            // Configurações do Servidor (Vêm do config.php)
            $mail->isSMTP();
            $mail->Host       = SMTP_HOST;
            $mail->SMTPAuth   = true;
            $mail->Username   = SMTP_USER;
            $mail->Password   = SMTP_PASS;
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS; // 'tls'
            $mail->Port       = SMTP_PORT;
            
            // Configurações de caracteres (para acentos funcionarem)
            $mail->CharSet = 'UTF-8';
            $mail->Encoding = 'base64';

            // Quem envia e Quem recebe
            // O Gmail exige que o "From" seja o e-mail autenticado
            $mail->setFrom(SMTP_USER, EMAIL_FROM_NAME); 
            
            // Você (dono do site) recebe o e-mail
            $mail->addAddress(SMTP_USER); 
            
            // Quando você clicar em "Responder", vai para o e-mail do cliente
            $mail->addReplyTo($fromEmail, $name);

            // Conteúdo do E-mail
            $mail->isHTML(true);
            $mail->Subject = "Contato Site: " . $subject;
            
            $mail->Body    = "
                <h2>Nova mensagem de contato</h2>
                <p><strong>Nome:</strong> {$name}</p>
                <p><strong>E-mail:</strong> {$fromEmail}</p>
                <p><strong>Assunto:</strong> {$subject}</p>
                <hr>
                <p><strong>Mensagem:</strong><br>" . nl2br(htmlspecialchars($messageBody)) . "</p>
                <br><small>Enviado através do site Centro Esportivo.</small>
            ";
            
            // Versão em texto puro para clientes de e-mail antigos
            $mail->AltBody = "Nome: {$name}\nE-mail: {$fromEmail}\nAssunto: {$subject}\n\nMensagem:\n{$messageBody}";

            $mail->send();
            return true;

        } 
        catch (Exception $e) 
        {
            // error_log("Erro PHPMailer: {$mail->ErrorInfo}");
            return false;
        }
    }
}