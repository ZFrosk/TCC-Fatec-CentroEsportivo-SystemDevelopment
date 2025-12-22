<?php

    // Importa a classe do mPDF (o autoload do composer já deve estar no init.php)
    use Mpdf\Mpdf;

    // Garante que a entidade User esteja disponível
    require_once '../app/models/Entitys/User.php';

    class UserPdf extends Controller
    {
        public function __construct()
        {
            // Garante que apenas usuários logados acessem para a geração de PDFs
            $this->requireUserLogin();
        }

        // Gera PDF com os cursos comprados pelo usuário.
        public function cursos()
        {
            // Carrega DAO e busca cursos comprados
            $orderDAO = $this->loadModel("orderDAO");
            // Usamos o método getPurchasedCourses que criamos no OrderDAO
            $courses = $orderDAO->getPurchasedCourses($this->currentUser->getUserId());

            // Prepara dados para a view
            $data['user'] = $this->currentUser;
            $data['courses'] = $courses;

            // Renderiza HTML da view e captura como string
            $html = $this->renderViewAsString('centro_esportivo/detailsPdfCursos', $data);

            // Gera e exibe o PDF
            $this->generatePdf($html, 'Meus_Cursos_Comprados.pdf');
        }

        // Gera PDF com os dados cadastrais do usuário.
        public function dados()
        {
            // Prepara dados para a view
            $data['user'] = $this->currentUser;

            // Renderiza HTML da view e captura como string
            $html = $this->renderViewAsString('centro_esportivo/detailsPdfDados', $data);

            // Gera e exibe o PDF
            $this->generatePdf($html, 'Meus_Dados_Cadastrais.pdf');
        }

        // Renderiza uma view e retorna o conteúdo como string para uso no PDF
        private function renderViewAsString($viewName, $data = [])
        {
            ob_start(); // Inicia o buffer de saída
            
            // Caminho para a view
            $viewPath = "../app/views/" . $viewName . ".php";

            if (file_exists($viewPath)) 
            {
                include $viewPath;
            } 
            else 
            {
                // Se a view não existir, limpa o buffer e mostra erro
                ob_end_clean();
                die("Erro: View de PDF não encontrada em: " . $viewPath);
            }

            return ob_get_clean(); // Retorna o conteúdo do buffer e limpa
        }

        // Gera o PDF usando mPDF e exibe no navegador
        private function generatePdf($html, $filename)
        {
            try 
            {
                $mpdf = new \Mpdf\Mpdf([
                    'mode' => 'utf-8', 'format' => 'A4',
                    'margin_left' => 15, 'margin_right' => 15, 
                    'margin_top' => 16, 'margin_bottom' => 16
                ]);
                
                $mpdf->SetHeader('Centro Esportivo||Gerado em: ' . date('d/m/Y H:i'));
                $mpdf->SetFooter('{PAGENO}');
                
                $mpdf->WriteHTML($html);
                $mpdf->Output($filename, 'I');
                
            } 
            catch (\Mpdf\MpdfException $e) 
            {
                echo "Erro ao gerar PDF: " . $e->getMessage();
            }
        }
    }
?>