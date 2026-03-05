<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\App;
use App\Core\Auth;

final class HomeController extends Controller
{
    public function index(): void
    {
        if (!Auth::check()) {
            header('Location: ' . App::baseUrl('/login'));
            return;
        }

        $this->view('home/index', [
            'title' => (string)App::config('app.site_title', 'Scènotone'),
            'baseUrl' => App::baseUrl(),
            'isAdmin' => Auth::isAdmin(),
        ]);
    }
}
