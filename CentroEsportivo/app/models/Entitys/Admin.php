<?php

    namespace App\Models\Entitys;

    class Admin
    {
        public function __construct(
            private int $admin_id = 0,
            private string $admin_name = '',
            private string $admin_email = '',
            private string $admin_password = ''
        ) {}

        // GETTERS
        public function getAdminId(): int
        {
            return $this->admin_id;
        }

        public function getAdminName(): string
        {
            return $this->admin_name;
        }

        public function getAdminEmail(): string
        {
            return $this->admin_email;
        }

        public function getAdminPassword(): string
        {
            return $this->admin_password;
        }

        // SETTERS
        public function setAdminId(int $admin_id): void
        {
            $this->admin_id = $admin_id;
        }

        public function setAdminName(string $admin_name): void
        {
            $this->admin_name = $admin_name;
        }

        public function setAdminEmail(string $admin_email): void
        {
            $this->admin_email = $admin_email;
        }

        public function setAdminPassword(string $admin_password): void
        {
            $this->admin_password = $admin_password;
        }
    }
?>
