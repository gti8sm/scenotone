<?php

declare(strict_types=1);

namespace App\Core;

final class PollyService
{
    public static function isEnabled(): bool
    {
        return (bool)App::config('polly.enabled', false);
    }

    public static function synthesizeToFile(string $text, string $voiceId, string $targetFile): void
    {
        if (!self::isEnabled()) {
            throw new \RuntimeException('Polly désactivé.');
        }

        if (!class_exists('Aws\\Polly\\PollyClient')) {
            throw new \RuntimeException('AWS SDK indisponible (vendor manquant).');
        }

        $region = (string)App::config('aws.region', 'eu-west-3');
        $accessKey = (string)App::config('aws.access_key', '');
        $secretKey = (string)App::config('aws.secret_key', '');

        if ($accessKey === '' || $secretKey === '') {
            throw new \RuntimeException('Identifiants AWS manquants.');
        }

        $format = (string)App::config('polly.output_format', 'mp3');

        $client = new \Aws\Polly\PollyClient([
            'version' => 'latest',
            'region' => $region,
            'credentials' => new \Aws\Credentials\Credentials($accessKey, $secretKey),
        ]);

        $result = $client->synthesizeSpeech([
            'Text' => $text,
            'OutputFormat' => $format,
            'VoiceId' => $voiceId,
            'Engine' => 'standard',
        ]);

        $stream = $result->get('AudioStream');
        if (!$stream) {
            throw new \RuntimeException('AudioStream vide.');
        }

        $dir = dirname($targetFile);
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $tmpFile = $targetFile . '.tmp';
        $fh = fopen($tmpFile, 'wb');
        if ($fh === false) {
            throw new \RuntimeException('Impossible d\'écrire le cache audio.');
        }

        while (!$stream->eof()) {
            fwrite($fh, $stream->read(8192));
        }

        fclose($fh);
        rename($tmpFile, $targetFile);
    }

    public static function cacheKey(string $text, string $voiceId): string
    {
        return hash('sha256', $voiceId . '|' . $text);
    }
}
