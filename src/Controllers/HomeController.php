<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\View;
use PDO;

final class HomeController
{
    public function __construct(
        private readonly View $view,
        private readonly PDO $pdo
    ) {
    }

    public function index(): string
    {
        $mysqlVersion = $this->pdo->query('SELECT VERSION()')->fetchColumn();

        return $this->view->render('home', [
            'title' => 'Početna',
            'mysqlVersion' => $mysqlVersion,
        ]);
    }
}