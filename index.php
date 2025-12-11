<?php

use Arch\Entities\UserEntity;

require_once __DIR__ . '/vendor/autoload.php';

try {

    $user = UserEntity::create(
        'Gustavo',
        'gustavo@teste.com',
        'minhasenha123'
    );

    echo 'ID: ' . $user->getId() . PHP_EOL;
    echo 'Name: ' . $user->getName() . PHP_EOL;
    echo 'E-mail: ' . $user->getEmail() . PHP_EOL;
    echo 'Password Hash: ' . $user->getPassword() . PHP_EOL;
    echo 'Created At: ' . $user->getCreatedAt()->format('Y-m-d H:i:s') . PHP_EOL;

    if (password_verify('minhasenha123', $user->getPassword())) {
        echo 'Senha verificada com sucesso!' . PHP_EOL;
    } else {
        echo 'Senha incorreta!' . PHP_EOL;
    }

} catch(Throwable $e) {
    echo 'Erro: ' . $e->getMessage();
}
