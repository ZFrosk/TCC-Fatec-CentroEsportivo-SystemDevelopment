<?php

    namespace App\Models\Entitys;

    class Product
    {
        public function __construct(
            private int $product_id = 0,
            private string $product_name = '',
            private string $product_category = '',
            private string $product_description = '',
            private string $product_image = '',
            private string $product_image2 = '',
            private string $product_image3 = '',
            private string $product_image4 = '',
            private float $product_price = 0.0,
            private int $product_special_offer = 0,
            private string $product_color = '',
            private string $product_view = ''
        ) {}

        // GETTERS
        public function getProductId(): int 
        { 
            return $this->product_id; 
        }
        
        public function getProductName(): string 
        { 
            return $this->product_name; 
        }

        public function getProductCategory(): string 
        { 
            return $this->product_category; 
        }

        public function getProductDescription(): string 
        { 
            return $this->product_description; 
        }

        public function getProductImage(): string 
        { 
            return $this->product_image; 
        }

        public function getProductImage2(): string 
        { 
            return $this->product_image2; 
        }

        public function getProductImage3(): string 
        { 
            return $this->product_image3; 
        }

        public function getProductImage4(): string 
        { 
            return $this->product_image4; 
        }

        public function getProductPrice(): float 
        { 
            return $this->product_price; 
        }

        public function getProductSpecialOffer(): int 
        { 
            return $this->product_special_offer; 
        }

        public function getProductColor(): string 
        { 
            return $this->product_color; 
        }

        public function getProductView(): string 
        { 
            return $this->product_view; 
        }

        // SETTERS
        public function setProductId(int $product_id): void 
        { 
            $this->product_id = $product_id; 
        }

        public function setProductName(string $product_name): void 
        { 
            $this->product_name = $product_name; 
        }

        public function setProductCategory(string $product_category): void 
        { 
            $this->product_category = $product_category; 
        }

        public function setProductDescription(string $product_description): void 
        { 
            $this->product_description = $product_description; 
        }

        public function setProductImage(string $product_image): void 
        { 
            $this->product_image = $product_image; 
        }

        public function setProductImage2(string $product_image2): void 
        { 
            $this->product_image2 = $product_image2; 
        }

        public function setProductImage3(string $product_image3): void 
        { 
            $this->product_image3 = $product_image3; 
        }

        public function setProductImage4(string $product_image4): void 
        { 
            $this->product_image4 = $product_image4; 
        }

        public function setProductPrice(float $product_price): void 
        { 
            $this->product_price = $product_price; 
        }

        public function setProductSpecialOffer(int $product_special_offer): void 
        { 
            $this->product_special_offer = $product_special_offer; 
        }

        public function setProductColor(string $product_color): void 
        { 
            $this->product_color = $product_color; 
        }

        public function setProductView(string $product_view): void 
        { 
            $this->product_view = $product_view;
        }

    }
?>
