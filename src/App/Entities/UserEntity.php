<?php 

namespace Arch\Entities;

use Arch\Services\PasswordHasher;
use Arch\Services\UuidGenerator;
use DateTimeImmutable;

class UserEntity
{

    private function __construct(
        private readonly string $id,
        private readonly string $name,
        private readonly string $email,
        private readonly string $passwordHash,
        private readonly DateTimeImmutable $createdAt
    ) {}

    public static function create(
        string $name, 
        string $email, 
        string $password
    ): self
    {
        return new self(
            UuidGenerator::generate(),  
            $name,
            $email,
            PasswordHasher::hash($password),
            new DateTimeImmutable()
        );
    }

    public function getId(): string { return  $this->id; }

    public function getName(): string { return $this->name; }

    public function getEmail(): string { return $this->email; }

    public function getPassword(): string { return  $this->passwordHash; }

    public function getCreatedAt(): DateTimeImmutable { return $this->createdAt; }
}

