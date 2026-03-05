<?php

declare(strict_types=1);

namespace App\Core;

final class LlmClient
{
    public static function parseScriptToJson(string $text): array
    {
        $provider = (string)App::config('llm.provider', 'openai');

        $apiKey = (string)App::config('llm.api_key', '');
        if ($apiKey === '') {
            throw new \RuntimeException('Clé API LLM manquante.');
        }

        $model = (string)App::config('llm.model', 'gpt-4o-mini');
        $endpoint = (string)App::config('llm.endpoint', 'https://api.openai.com/v1/chat/completions');
        $timeout = (int)App::config('llm.timeout_seconds', 60);

        $prompt = self::buildPrompt($text);

        $content = match ($provider) {
            'openai' => self::callOpenAi($endpoint, $apiKey, $model, $timeout, $prompt),
            'anthropic' => self::callAnthropic($endpoint, $apiKey, $model, $timeout, $prompt),
            default => throw new \RuntimeException('LLM provider non supporté.'),
        };

        $content = trim($content);
        $content = self::extractJsonFromText($content);

        $jsonLines = json_decode($content, true);
        if (!is_array($jsonLines)) {
            throw new \RuntimeException('Le LLM n\'a pas renvoyé un JSON valide.');
        }

        return self::validateLines($jsonLines);
    }

    private static function callOpenAi(string $endpoint, string $apiKey, string $model, int $timeout, string $prompt): string
    {
        $payload = [
            'model' => $model,
            'temperature' => 0,
            'messages' => [
                ['role' => 'system', 'content' => 'Tu es un extracteur strict de données.'],
                ['role' => 'user', 'content' => $prompt],
            ],
        ];

        $response = self::postJson($endpoint, [
            'Content-Type: application/json',
            'Authorization: Bearer ' . $apiKey,
        ], $payload, $timeout);

        $data = json_decode($response, true);
        if (!is_array($data)) {
            throw new \RuntimeException('Réponse OpenAI invalide.');
        }

        $content = $data['choices'][0]['message']['content'] ?? null;
        if (!is_string($content) || trim($content) === '') {
            throw new \RuntimeException('Réponse OpenAI vide.');
        }

        return $content;
    }

    private static function callAnthropic(string $endpoint, string $apiKey, string $model, int $timeout, string $prompt): string
    {
        if ($endpoint === '') {
            $endpoint = 'https://api.anthropic.com/v1/messages';
        }

        $anthropicVersion = (string)App::config('llm.anthropic_version', '2023-06-01');

        $payload = [
            'model' => $model,
            'max_tokens' => 2048,
            'temperature' => 0,
            'system' => 'Tu es un extracteur strict de données.',
            'messages' => [
                ['role' => 'user', 'content' => $prompt],
            ],
        ];

        $response = self::postJson($endpoint, [
            'Content-Type: application/json',
            'x-api-key: ' . $apiKey,
            'anthropic-version: ' . $anthropicVersion,
        ], $payload, $timeout);

        $data = json_decode($response, true);
        if (!is_array($data)) {
            throw new \RuntimeException('Réponse Anthropic invalide.');
        }

        $content0 = $data['content'][0]['text'] ?? null;
        if (!is_string($content0) || trim($content0) === '') {
            throw new \RuntimeException('Réponse Anthropic vide.');
        }

        return $content0;
    }

    private static function postJson(string $endpoint, array $headers, array $payload, int $timeout): string
    {
        $json = json_encode($payload);
        if (!is_string($json)) {
            throw new \RuntimeException('Erreur encodage JSON.');
        }

        $ch = curl_init($endpoint);
        if ($ch === false) {
            throw new \RuntimeException('cURL indisponible.');
        }

        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_POSTFIELDS => $json,
            CURLOPT_TIMEOUT => $timeout,
        ]);

        $response = curl_exec($ch);
        $httpCode = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlErr = curl_error($ch);
        curl_close($ch);

        if ($response === false) {
            throw new \RuntimeException('Erreur cURL: ' . $curlErr);
        }
        if ($httpCode < 200 || $httpCode >= 300) {
            throw new \RuntimeException('Erreur LLM HTTP ' . $httpCode . ': ' . self::truncate($response, 500));
        }

        return $response;
    }

    private static function buildPrompt(string $text): string
    {
        $text = trim($text);
        $text = self::truncate($text, 15000);

        return "Retourne UNIQUEMENT un JSON valide (pas de markdown, pas d'explications).\n"
            . "Format: [{\"personnage\":\"NOM\",\"texte\":\"Réplique\"}, ...]\n"
            . "Contraintes:\n"
            . "- personnage: string non vide\n"
            . "- texte: string non vide\n"
            . "- Ne renvoie que le tableau JSON\n\n"
            . "SCRIPT:\n" . $text;
    }

    private static function validateLines(array $jsonLines): array
    {
        $out = [];

        foreach ($jsonLines as $row) {
            if (!is_array($row)) {
                continue;
            }

            $personnage = $row['personnage'] ?? $row['character'] ?? null;
            $texte = $row['texte'] ?? $row['text'] ?? null;

            if (!is_string($personnage) || !is_string($texte)) {
                continue;
            }

            $personnage = trim($personnage);
            $texte = trim($texte);

            if ($personnage === '' || $texte === '') {
                continue;
            }

            $out[] = ['personnage' => $personnage, 'texte' => $texte];
        }

        if ($out === []) {
            throw new \RuntimeException('JSON LLM vide ou non conforme.');
        }

        return $out;
    }

    private static function extractJsonFromText(string $content): string
    {
        $start = strpos($content, '[');
        $end = strrpos($content, ']');

        if ($start === false || $end === false || $end <= $start) {
            return $content;
        }

        return substr($content, $start, $end - $start + 1);
    }

    private static function truncate(string $s, int $max): string
    {
        if (mb_strlen($s, 'UTF-8') <= $max) {
            return $s;
        }

        return mb_substr($s, 0, $max, 'UTF-8');
    }
}
