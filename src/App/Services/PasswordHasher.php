<?php 

namespace Arch\Services;

class PasswordHasher
{
    public static function hash(string $password): string 
    {
        return password_hash($password, PASSWORD_BCRYPT);
    }
}
