<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\App;
use App\Core\Auth;
use App\Core\Controller;
use App\Core\Database;
use App\Core\LlmClient;
use App\Core\PdfExtractor;
use App\Core\Settings;
use PDO;

final class PlayController extends Controller
{
    public function index(): void
    {
        if (!Auth::check()) {
            header('Location: ' . App::baseUrl('/login'));
            return;
        }

        $pdo = Database::getInstance((array)App::config('', []))->pdo();
        $stmt = $pdo->prepare('SELECT id, title, author, created_at FROM plays WHERE user_id = :uid ORDER BY created_at DESC');
        $stmt->execute(['uid' => Auth::userId()]);
        $plays = $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];

        $this->view('plays/index', [
            'title' => 'Mes pièces',
            'baseUrl' => App::baseUrl(),
            'plays' => $plays,
        ]);
    }

    public function uploadForm(): void
    {
        if (!Auth::check()) {
            header('Location: ' . App::baseUrl('/login'));
            return;
        }

        $this->view('plays/upload', [
            'title' => 'Upload script',
            'baseUrl' => App::baseUrl(),
        ]);
    }

    public function upload(): void
    {
        if (!Auth::check()) {
            header('Location: ' . App::baseUrl('/login'));
            return;
        }

        $title = trim((string)($_POST['title'] ?? ''));
        $author = trim((string)($_POST['author'] ?? ''));

        $errors = [];
        if ($title === '') {
            $errors[] = 'Titre manquant.';
        }
        if (!isset($_FILES['script']) || !is_array($_FILES['script'])) {
            $errors[] = 'Fichier manquant.';
        }

        if ($errors !== []) {
            $this->view('plays/upload', [
                'title' => 'Upload script',
                'baseUrl' => App::baseUrl(),
                'errors' => $errors,
            ]);
            return;
        }

        $file = $_FILES['script'];
        $tmp = (string)($file['tmp_name'] ?? '');
        $name = (string)($file['name'] ?? '');
        $err = (int)($file['error'] ?? UPLOAD_ERR_NO_FILE);

        if ($err !== UPLOAD_ERR_OK || $tmp === '') {
            $this->view('plays/upload', [
                'title' => 'Upload script',
                'baseUrl' => App::baseUrl(),
                'errors' => ['Erreur upload.'],
            ]);
            return;
        }

        $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
        if (!in_array($ext, ['pdf', 'docx'], true)) {
            $this->view('plays/upload', [
                'title' => 'Upload script',
                'baseUrl' => App::baseUrl(),
                'errors' => ['Extension non supportée.'],
            ]);
            return;
        }

        $storageDir = dirname(__DIR__, 2) . '/storage/uploads';
        if (!is_dir($storageDir)) {
            mkdir($storageDir, 0755, true);
        }

        $safeName = preg_replace('/[^a-zA-Z0-9._-]/', '_', $name) ?: 'script.' . $ext;
        $target = $storageDir . '/' . time() . '_' . $safeName;

        if (!move_uploaded_file($tmp, $target)) {
            $this->view('plays/upload', [
                'title' => 'Upload script',
                'baseUrl' => App::baseUrl(),
                'errors' => ['Impossible de sauvegarder le fichier.'],
            ]);
            return;
        }

        $text = '';
        if ($ext === 'docx') {
            $text = $this->extractDocxText($target);
        }

        if ($ext === 'pdf') {
            try {
                $text = PdfExtractor::extractText($target);
            } catch (\Throwable $e) {
                $this->view('plays/upload', [
                    'title' => 'Upload script',
                    'baseUrl' => App::baseUrl(),
                    'errors' => ['Erreur extraction PDF: ' . $e->getMessage()],
                ]);
                return;
            }
        }

        $pdo = Database::getInstance((array)App::config('', []))->pdo();
        $engine = Settings::get($pdo, 'script_parser_engine', 'stub');

        if ($text === '') {
            $this->view('plays/upload', [
                'title' => 'Upload script',
                'baseUrl' => App::baseUrl(),
                'errors' => ['Extraction de texte indisponible pour ce fichier (PDF) ou contenu vide.'],
            ]);
            return;
        }

        try {
            if ($engine === 'llm') {
                $lines = LlmClient::parseScriptToJson($text);
            } else {
                $lines = $this->parseStub($text);
            }
        } catch (\Throwable $e) {
            $this->view('plays/upload', [
                'title' => 'Upload script',
                'baseUrl' => App::baseUrl(),
                'errors' => ['Erreur parsing: ' . $e->getMessage()],
            ]);
            return;
        }

        $pdo->beginTransaction();
        try {
            $stmt = $pdo->prepare('INSERT INTO plays (user_id, title, author) VALUES (:uid, :title, :author)');
            $stmt->execute([
                'uid' => Auth::userId(),
                'title' => $title,
                'author' => $author === '' ? null : $author,
            ]);
            $playId = (int)$pdo->lastInsertId();

            $characterIds = [];
            $order = 1;

            foreach ($lines as $row) {
                $character = (string)($row['personnage'] ?? '');
                $textLine = (string)($row['texte'] ?? '');

                if ($character === '' || $textLine === '') {
                    continue;
                }

                if (!isset($characterIds[$character])) {
                    $stmt = $pdo->prepare('INSERT INTO characters (play_id, name, total_lines) VALUES (:pid, :name, 0)');
                    $stmt->execute(['pid' => $playId, 'name' => $character]);
                    $characterIds[$character] = (int)$pdo->lastInsertId();
                }

                $stmt = $pdo->prepare('INSERT INTO lines (play_id, character_id, line_text, order_index, act, scene) VALUES (:pid, :cid, :text, :ord, NULL, NULL)');
                $stmt->execute([
                    'pid' => $playId,
                    'cid' => $characterIds[$character],
                    'text' => $textLine,
                    'ord' => $order,
                ]);
                $order++;
            }

            foreach ($characterIds as $character => $cid) {
                $stmt = $pdo->prepare('UPDATE characters SET total_lines = (SELECT COUNT(*) FROM lines WHERE character_id = :cid) WHERE id = :cid');
                $stmt->execute(['cid' => $cid]);
            }

            $pdo->commit();
        } catch (\Throwable $e) {
            $pdo->rollBack();
            $this->view('plays/upload', [
                'title' => 'Upload script',
                'baseUrl' => App::baseUrl(),
                'errors' => ['Erreur DB: ' . $e->getMessage()],
            ]);
            return;
        }

        header('Location: ' . App::baseUrl('/plays'));
    }

    private function extractDocxText(string $filePath): string
    {
        $zip = new \ZipArchive();
        if ($zip->open($filePath) !== true) {
            return '';
        }

        $xml = $zip->getFromName('word/document.xml');
        $zip->close();

        if (!is_string($xml) || $xml === '') {
            return '';
        }

        $xml = str_replace(['</w:p>', '</w:tr>'], "\n", $xml);
        $text = strip_tags($xml);
        $text = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $text = preg_replace("/\n{3,}/", "\n\n", $text) ?? $text;

        return trim($text);
    }

    private function parseStub(string $text): array
    {
        $out = [];
        $rows = preg_split("/\R/", $text) ?: [];

        foreach ($rows as $row) {
            $row = trim((string)$row);
            if ($row === '') {
                continue;
            }

            if (preg_match('/^([A-ZÀÂÄÇÉÈÊËÎÏÔÖÙÛÜŸ\'\- ]{2,}):\s*(.+)$/u', $row, $m)) {
                $out[] = ['personnage' => trim($m[1]), 'texte' => trim($m[2])];
                continue;
            }

            $out[] = ['personnage' => 'NARRATEUR', 'texte' => $row];
        }

        return $out;
    }
}
