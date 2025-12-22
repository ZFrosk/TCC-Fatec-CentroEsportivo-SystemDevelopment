<?php

    namespace App\Models\Entitys;

    class Order
    {
        public function __construct(
            private int $order_id = 0,
            private float $order_cost = 0.0,
            private string $order_status = '',
            private string $order_date = '',
            private ?User $user = null
        ) {}

        // GETTERS
        public function getOrderId(): int
        {
            return $this->order_id;
        }

        public function getOrderCost(): float
        {
            return $this->order_cost;
        }

        public function getOrderStatus(): string
        {
            return $this->order_status;
        }

        public function getOrderDate(): string
        {
            return $this->order_date;
        }

        public function getUser() 
        {
            return $this->user;
        }

        // SETTERS
        public function setOrderId(int $order_id): void
        {
            $this->order_id = $order_id;
        }

        public function setOrderCost(float $order_cost): void
        {
            $this->order_cost = $order_cost;
        }

        public function setOrderStatus(string $order_status): void
        {
            $this->order_status = $order_status;
        }

        public function setOrderDate(string $order_date): void
        {
            $this->order_date = $order_date;
        }

        public function setUser($user): void
        {
            $this->user = $user;
        }
            
    }
?>
