<?php

namespace App\Models\Entitys;

class OrderItem
{
    public function __construct(
        private int $item_id = 0,
        private string $product_name = "",
        private string $product_image = "",
        private float $product_price = 0.0, 
        private int $product_quantity = 0,
        private string $order_date = "",
        private ?Order $order = null,
        private ?Product $product = null
    ) {}

    // GETTERS
    public function getItemId(): int
    {
        return $this->item_id;
    }
    
    public function getProductName(): string
    {
        return $this->product_name;
    }
    
    public function getProductPrice(): float
    {
        return $this->product_price;
    }

    public function getProductQuantity(): int
    {
        return $this->product_quantity;
    }

    public function getOrderDate(): string
    {
        return $this->order_date;
    }

    public function getOrder(): ?Order
    {
        return $this->order;
    }

    public function getProduct(): ?Product
    {
        return $this->product;
    }

    // SETTERS
    public function setItemId(int $item_id): void
    {
        $this->item_id = $item_id;
    }
    
    public function setProductQuantity(int $product_quantity): void
    {
        $this->product_quantity = $product_quantity;
    }

    public function setOrderDate(string $order_date): void
    {
        $this->order_date = $order_date;
    }

    public function setOrder(Order $order): void
    {
        $this->order = $order;
    }

    public function setProduct(Product $product): void
    {
        $this->product = $product;
    }
}