<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\App;
use App\Core\Auth;
use App\Core\Controller;
use App\Core\Database;
use PDO;

final class AuthController extends Controller
{
    public function loginForm(): void
    {
        if (Auth::check()) {
            header('Location: ' . App::baseUrl('/'));
            return;
        }

        $this->view('auth/login', [
            'title' => 'Connexion',
            'baseUrl' => App::baseUrl(),
        ]);
    }

    public function login(): void
    {
        if (Auth::check()) {
            header('Location: ' . App::baseUrl('/'));
            return;
        }

        $email = trim((string)($_POST['email'] ?? ''));
        $password = (string)($_POST['password'] ?? '');

        $errors = [];
        if ($email === '' || $password === '') {
            $errors[] = 'Identifiants manquants.';
        }

        if ($errors !== []) {
            $this->view('auth/login', [
                'title' => 'Connexion',
                'baseUrl' => App::baseUrl(),
                'errors' => $errors,
            ]);
            return;
        }

        try {
            $pdo = Database::getInstance((array)App::config('', []))->pdo();
            $stmt = $pdo->prepare('SELECT id, nom, email, password, is_admin FROM users WHERE email = :email LIMIT 1');
            $stmt->execute(['email' => $email]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$user || !password_verify($password, (string)$user['password'])) {
                $this->view('auth/login', [
                    'title' => 'Connexion',
                    'baseUrl' => App::baseUrl(),
                    'errors' => ['Email ou mot de passe incorrect.'],
                ]);
                return;
            }

            Auth::login($user);
            header('Location: ' . App::baseUrl('/'));
        } catch (\Throwable $e) {
            $this->view('auth/login', [
                'title' => 'Connexion',
                'baseUrl' => App::baseUrl(),
                'errors' => ['Erreur: ' . $e->getMessage()],
            ]);
        }
    }

    public function logout(): void
    {
        Auth::logout();
        header('Location: ' . App::baseUrl('/login'));
    }
}
