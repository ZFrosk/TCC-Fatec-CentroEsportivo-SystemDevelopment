<?php
    namespace App\Models\DAO;

    // Inclui a entidade Order.
    require_once(__DIR__ . '/../Entitys/Product.php');

    use App\Models\Entitys\Product;
    use App\Core\Database;

    class ProductDAO
    {
        /**
        * Instância do objeto Database que gerencia conexão e execução de queries.
        */
        protected $db;

        /**
        * Cria a instância e inicializa o banco.
        */
        public function __construct()
        {
            $this->db = new Database();
        }



        /*
            Cria um novo produto no banco de dados.
            Usado no painel administrativo ao cadastrar cursos.
        */
        public function createProduct($name, $description, $price, $category, $color, $img1, $img2, $img3, $img4): bool
        {
            $query = "INSERT INTO products 
                (product_name, product_description, product_price, product_category, product_color, 
                product_image, product_image2, product_image3, product_image4)
                VALUES (:name, :description, :price, :category, :color, :img1, :img2, :img3, :img4)";

            $params = [
                'name' => $name,
                'description' => $description,
                'price' => $price,
                'category' => $category,
                'color' => $color,
                'img1' => $img1,
                'img2' => $img2,
                'img3' => $img3,
                'img4' => $img4
            ];

            return $this->db->write($query, $params);
        }



        /*
            Exclui um produto do banco pelo ID.
            Usado pelo administrador no painel para apagar cursos.
        */
        public function deleteProduct(int $product_id): bool
        {
            $query = "DELETE FROM products WHERE product_id = :product_id";

            $params = ['product_id' => $product_id];
            return $this->db->write($query, $params);
        }



        /*
            Atualiza os dados de um produto do banco pelo ID.
            Usado pelo administrador no painel para atualizar cursos.
        */
        public function updateProduct(Product $product): bool
        {
            $query = "UPDATE products SET 
                        product_name = :name,
                        product_description = :description,
                        product_price = :price,
                        product_category = :category,
                        product_color = :color
                    WHERE product_id = :id";

            $params = [
                'id' => $product->getProductId(),
                'name' => $product->getProductName(),
                'description' => $product->getProductDescription(),
                'price' => $product->getProductPrice(),
                'category' => $product->getProductCategory(),
                'color' => $product->getProductColor()
            ];

            return $this->db->write($query, $params);
        }



        /*
            Busca um produto pelo ID.
            Usado, por exemplo, no carrinho ou na tela de detalhes de produto.
        */
        public function getProductById(int $id): ?Product
        {
            $query = "SELECT * FROM products WHERE product_id = :id LIMIT 1";
            $result = $this->db->read($query, ['id' => $id]);

            if ($result && isset($result[0])) 
            {
                return $this->createProductFromRow($result[0]);
            }

            return null;
        }



        /*
            Lista todos os produtos do banco.
            Usado na página inicial para exibir todos os cursos disponíveis.
        */
        public function listAll(): array
        {
            $query = "SELECT * FROM products";
            $dados = $this->db->read($query);

            $produtos = [];

            if (is_array($dados)) 
            {
                foreach ($dados as $linha) 
                {
                    $produto = new Product(
                        (int)$linha->product_id,
                        $linha->product_name ?? '',
                        $linha->product_category ?? '',
                        $linha->product_description ?? '',
                        $linha->product_image ?? '',
                        $linha->product_image2 ?? '',
                        $linha->product_image3 ?? '',
                        $linha->product_image4 ?? '',
                        (float)($linha->product_price ?? 0.0),
                        (int)($linha->product_special_offer ?? 0),
                        $linha->product_color ?? '',
                        $linha->product_view ?? ''
                    );
                    $produtos[] = $produto;
                }
            }

            return $produtos;
        }



        /*
            Busca um curso pelo campo `product_view`.
            Usado no Controller para abrir páginas específicas
            (ex.: danceCourse.php) através do nome do arquivo da view.
        */
        public function getCourseByName($name): ?Product
        {
            $sql = "SELECT * FROM products WHERE product_view = :name LIMIT 1";
            $result = $this->db->read($sql, ['name' => $name]);

            if ($result && is_array($result)) 
            {
                return $this->createProductFromRow($result[0]);
            }

            return null;
        }



        /*
            Cria um objeto Product a partir de uma linha retornada do banco.
        */
        private function createProductFromRow($row): Product
        {
            return new Product(
                product_id: (int)$row->product_id,
                product_name: $row->product_name,
                product_category: $row->product_category ?? '',
                product_description: $row->product_description ?? '',
                product_image: $row->product_image ?? '',
                product_image2: $row->product_image2 ?? '',
                product_image3: $row->product_image3 ?? '',
                product_image4: $row->product_image4 ?? '',
                product_price: (float)$row->product_price,
                product_special_offer: (int)($row->product_special_offer ?? 0),
                product_color: $row->product_color ?? '',
                product_view: $row->product_view ?? ''
            );
        }


        
        /*
            Retorna uma lista de outros produtos, excluindo o ID fornecido.
            Usado na página de detalhes do produto para sugerir outros cursos.
        */
        public function getOtherProducts(int $excludeId, int $limit = 3): array
        {
            // Garante que o limite seja sempre um número inteiro positivo.
            $limit = max(1, $limit);

            // Injetamos o LIMIT diretamente na query. Como garantimos que é um
            // inteiro, esta operação é segura contra SQL Injection.
            $query = "SELECT * FROM products WHERE product_id != :exclude_id LIMIT $limit";
            
            $params = ['exclude_id' => $excludeId];
            
            $result = $this->db->read($query, $params);

            $products = [];
            
            if ($result && is_array($result)) 
            {
                foreach ($result as $row) 
                {
                    $products[] = $this->createProductFromRow($row);
                }
            }
            
            return $products;
        }
    }
?>
