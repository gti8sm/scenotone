<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\App;
use App\Core\Auth;
use App\Core\Database;
use App\Core\PollyService;
use PDO;

final class AudioController
{
    public function polly(): void
    {
        if (!Auth::check()) {
            http_response_code(401);
            echo '401';
            return;
        }

        $playId = (int)($_GET['play_id'] ?? 0);
        $lineId = (int)($_GET['line_id'] ?? 0);
        $voice = (string)($_GET['voice'] ?? App::config('polly.voice_default', 'Lea'));

        if ($playId <= 0 || $lineId <= 0) {
            http_response_code(400);
            echo '400';
            return;
        }

        $pdo = Database::getInstance((array)App::config('', []))->pdo();

        $stmt = $pdo->prepare('SELECT id FROM plays WHERE id = :pid AND user_id = :uid LIMIT 1');
        $stmt->execute(['pid' => $playId, 'uid' => Auth::userId()]);
        $play = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$play) {
            http_response_code(403);
            echo '403';
            return;
        }

        $stmt = $pdo->prepare(
            'SELECT l.line_text, c.name AS character_name '
            . 'FROM lines l '
            . 'JOIN characters c ON c.id = l.character_id '
            . 'WHERE l.id = :lid AND l.play_id = :pid LIMIT 1'
        );
        $stmt->execute(['lid' => $lineId, 'pid' => $playId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$row) {
            http_response_code(404);
            echo '404';
            return;
        }

        $text = (string)($row['line_text'] ?? '');
        $text = trim($text);
        if ($text === '') {
            http_response_code(400);
            echo '400';
            return;
        }

        $cacheDir = dirname(__DIR__, 2) . '/storage/cache/polly';
        $key = PollyService::cacheKey($text, $voice);
        $file = $cacheDir . '/' . $key . '.mp3';

        if (!is_file($file)) {
            PollyService::synthesizeToFile($text, $voice, $file);
        }

        header('Content-Type: audio/mpeg');
        header('Cache-Control: public, max-age=31536000');
        readfile($file);
    }
}
