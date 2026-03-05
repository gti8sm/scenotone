<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\App;
use App\Core\Auth;
use App\Core\Controller;
use App\Core\Database;
use App\Core\Settings;
use PDO;

final class PrompterController extends Controller
{
    public function select(): void
    {
        if (!Auth::check()) {
            header('Location: ' . App::baseUrl('/login'));
            return;
        }

        $pdo = Database::getInstance((array)App::config('', []))->pdo();

        $stmt = $pdo->prepare('SELECT id, title FROM plays WHERE user_id = :uid ORDER BY created_at DESC');
        $stmt->execute(['uid' => Auth::userId()]);
        $plays = $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];

        $playId = (int)($_GET['play_id'] ?? 0);
        $characters = [];
        $playTitle = '';

        if ($playId > 0) {
            $stmt = $pdo->prepare('SELECT id, title FROM plays WHERE id = :pid AND user_id = :uid LIMIT 1');
            $stmt->execute(['pid' => $playId, 'uid' => Auth::userId()]);
            $play = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($play) {
                $playTitle = (string)($play['title'] ?? '');
                $stmt = $pdo->prepare('SELECT id, name, total_lines FROM characters WHERE play_id = :pid ORDER BY total_lines DESC, name ASC');
                $stmt->execute(['pid' => $playId]);
                $characters = $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
            }
        }

        $this->view('prompter/select', [
            'title' => 'Souffleur audio',
            'baseUrl' => App::baseUrl(),
            'plays' => $plays,
            'playId' => $playId,
            'playTitle' => $playTitle,
            'characters' => $characters,
        ]);
    }

    public function play(): void
    {
        if (!Auth::check()) {
            header('Location: ' . App::baseUrl('/login'));
            return;
        }

        $playId = (int)($_GET['play_id'] ?? 0);
        $characterId = (int)($_GET['character_id'] ?? 0);

        if ($playId <= 0 || $characterId <= 0) {
            header('Location: ' . App::baseUrl('/prompter/select'));
            return;
        }

        $pdo = Database::getInstance((array)App::config('', []))->pdo();

        $stmt = $pdo->prepare('SELECT id, title FROM plays WHERE id = :pid AND user_id = :uid LIMIT 1');
        $stmt->execute(['pid' => $playId, 'uid' => Auth::userId()]);
        $play = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$play) {
            header('Location: ' . App::baseUrl('/prompter/select'));
            return;
        }

        $stmt = $pdo->prepare('SELECT id, name FROM characters WHERE id = :cid AND play_id = :pid LIMIT 1');
        $stmt->execute(['cid' => $characterId, 'pid' => $playId]);
        $character = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$character) {
            header('Location: ' . App::baseUrl('/prompter/select?play_id=' . $playId));
            return;
        }

        $stmt = $pdo->prepare(
            'SELECT l.id, l.order_index, l.line_text, c.name AS character_name, c.id AS character_id '
            . 'FROM lines l '
            . 'JOIN characters c ON c.id = l.character_id '
            . 'WHERE l.play_id = :pid '
            . 'ORDER BY l.order_index ASC'
        );
        $stmt->execute(['pid' => $playId]);
        $lines = $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];

        $voiceMap = [];
        try {
            $raw = Settings::get($pdo, 'polly_voice_map', '{}');
            $decoded = json_decode((string)$raw, true);
            if (is_array($decoded)) {
                $voiceMap = $decoded;
            }
        } catch (\Throwable $e) {
            $voiceMap = [];
        }

        $this->view('prompter/play', [
            'title' => 'Souffleur audio',
            'baseUrl' => App::baseUrl(),
            'playId' => $playId,
            'playTitle' => (string)($play['title'] ?? ''),
            'characterId' => $characterId,
            'characterName' => (string)($character['name'] ?? ''),
            'lines' => $lines,
            'voiceMap' => $voiceMap,
        ]);
    }
}
