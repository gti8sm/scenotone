<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\App;

final class HomeController extends Controller
{
    public function index(): void
    {
        $this->view('home/index', [
            'title' => (string)App::config('app.site_title', 'Scènotone'),
            'baseUrl' => App::baseUrl(),
        ]);
    }
}
