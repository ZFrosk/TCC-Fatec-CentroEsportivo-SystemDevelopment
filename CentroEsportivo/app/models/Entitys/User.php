<?php
    namespace App\Models\Entitys;

    class User
    {
        public function __construct(
            private int $user_id = 0,
            private string $url_address = '',
            private string $username = '',
            private string $email = '',
            private string $password = '',
            private string $date = '',
            private ?string $oauth_provider = null,
            private ?string $oauth_uid = null,
            private ?string $picture = null
        ) {}

        // Getters
        public function getUserId(): int 
        { 
            return $this->user_id; 
        }

        public function getUrlAddress(): string 
        { 
            return $this->url_address; 
        }

        public function getUsername(): string 
        { 
            return $this->username; 
        }

        public function getEmail(): string 
        { 
            return $this->email; 
        }

        public function getPassword(): string 
        { 
            return $this->password; 
        }

        public function getDate(): string 
        { 
            return $this->date; 
        }

        public function getOauthProvider(): ?string 
        { 
            return $this->oauth_provider; 
        }

        public function getOauthUid(): ?string 
        { 
            return $this->oauth_uid; 
        }

        public function getPicture(): ?string 
        { 
            return $this->picture; 
        }

        
        // Setters
        public function setUserId(int $id): void 
        { 
            $this->user_id = $id; 
        }

        public function setUrlAddress(string $url): void 
        { 
            $this->url_address = $url; 
        }

        public function setUsername(string $username): void 
        { 
            $this->username = $username; 
        }

        public function setEmail(string $email): void 
        { 
            $this->email = $email; 
        }

        public function setPassword(string $password): void 
        { 
            $this->password = $password; 
        }

        public function setDate(string $date): void 
        { 
            $this->date = $date; 
        }

        public function setOauthProvider(?string $provider): void 
        { 
            $this->oauth_provider = $provider; 
        }

        public function setOauthUid(?string $uid): void 
        { 
            $this->oauth_uid = $uid; 
        }

        public function setPicture(?string $picture): void 
        { 
            $this->picture = $picture; 
        }
    }
?>
