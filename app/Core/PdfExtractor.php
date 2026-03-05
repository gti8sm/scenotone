<?php

declare(strict_types=1);

namespace App\Core;

final class PdfExtractor
{
    public static function extractText(string $filePath): string
    {
        if (!class_exists('Smalot\\PdfParser\\Parser')) {
            throw new \RuntimeException('PDF parser indisponible (vendor manquant).');
        }

        try {
            $parser = new \Smalot\PdfParser\Parser();
            $pdf = $parser->parseFile($filePath);
            $text = $pdf->getText();
            $text = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');
            $text = preg_replace("/\n{3,}/", "\n\n", $text) ?? $text;
            return trim((string)$text);
        } catch (\Throwable $e) {
            throw new \RuntimeException('Extraction PDF impossible: ' . $e->getMessage());
        }
    }
}
