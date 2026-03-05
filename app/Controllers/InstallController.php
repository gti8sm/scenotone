<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\App;
use App\Core\Controller;
use App\Core\Migrations;
use PDO;

final class InstallController extends Controller
{
    public function index(): void
    {
        if ($this->isInstalled()) {
            header('Location: ' . App::baseUrl('/'));
            return;
        }

        $this->view('install/index', [
            'title' => 'Installation',
            'baseUrl' => App::baseUrl(),
        ]);
    }

    public function run(): void
    {
        if ($this->isInstalled()) {
            header('Location: ' . App::baseUrl('/'));
            return;
        }

        $dbHost = (string)($_POST['db_host'] ?? 'localhost');
        $dbPort = (int)($_POST['db_port'] ?? 3306);
        $dbName = (string)($_POST['db_name'] ?? '');
        $dbUser = (string)($_POST['db_user'] ?? '');
        $dbPass = (string)($_POST['db_pass'] ?? '');

        $siteTitle = (string)($_POST['site_title'] ?? 'Scènotone');

        $adminNom = (string)($_POST['admin_nom'] ?? '');
        $adminEmail = (string)($_POST['admin_email'] ?? '');
        $adminPass = (string)($_POST['admin_pass'] ?? '');

        $errors = [];

        if ($dbName === '' || $dbUser === '') {
            $errors[] = 'Paramètres DB incomplets.';
        }
        if ($adminEmail === '' || $adminPass === '' || $adminNom === '') {
            $errors[] = 'Compte admin incomplet.';
        }

        if ($errors !== []) {
            $this->view('install/index', [
                'title' => 'Installation',
                'baseUrl' => App::baseUrl(),
                'errors' => $errors,
            ]);
            return;
        }

        $dsn = "mysql:host={$dbHost};port={$dbPort};dbname={$dbName};charset=utf8mb4";

        try {
            $pdo = new PDO($dsn, $dbUser, $dbPass, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);

            $migrationsDir = dirname(__DIR__, 2) . '/database/migrations';
            $ran = Migrations::run($pdo, $migrationsDir);

            $hash = password_hash($adminPass, PASSWORD_DEFAULT);

            $stmt = $pdo->prepare('INSERT INTO users (nom, email, password, is_admin) VALUES (:nom, :email, :password, 1)');
            $stmt->execute([
                'nom' => $adminNom,
                'email' => $adminEmail,
                'password' => $hash,
            ]);

            $token = bin2hex(random_bytes(24));

            $localConfig = [
                'db' => [
                    'host' => $dbHost,
                    'port' => $dbPort,
                    'name' => $dbName,
                    'user' => $dbUser,
                    'pass' => $dbPass,
                    'charset' => 'utf8mb4',
                ],
                'app' => [
                    'site_title' => $siteTitle,
                ],
                'maintenance' => [
                    'migration_token' => $token,
                ],
            ];

            $configDir = dirname(__DIR__, 2) . '/config';
            $localFile = $configDir . '/config.local.php';
            $content = "<?php\n\nreturn " . var_export($localConfig, true) . ";\n";

            if (file_put_contents($localFile, $content, LOCK_EX) === false) {
                throw new \RuntimeException('Impossible d\'écrire config.local.php');
            }

            $storageDir = dirname(__DIR__, 2) . '/storage';
            if (!is_dir($storageDir)) {
                mkdir($storageDir, 0755, true);
            }
            file_put_contents($storageDir . '/installed.lock', (string)time(), LOCK_EX);

            $this->view('install/success', [
                'title' => 'Installation',
                'baseUrl' => App::baseUrl(),
                'ran' => $ran,
            ]);
        } catch (\Throwable $e) {
            $this->view('install/index', [
                'title' => 'Installation',
                'baseUrl' => App::baseUrl(),
                'errors' => ['Erreur installation: ' . $e->getMessage()],
            ]);
        }
    }

    private function isInstalled(): bool
    {
        $storageDir = dirname(__DIR__, 2) . '/storage';
        return is_file($storageDir . '/installed.lock') || is_file(dirname(__DIR__, 2) . '/config/config.local.php');
    }
}
