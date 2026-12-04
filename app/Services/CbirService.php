<?php

namespace App\Services;

use Exception;
use Illuminate\Support\Facades\Http;

class CbirService
{
    public function extractFeatures(string $filePath, string $fileName): array
    {
        $url = rtrim((string) config('services.cbir.url'), '/');

        if ($url === '') {
            throw new Exception('URL server CBIR belum dikonfigurasi.');
        }

        $image = @file_get_contents($filePath);

        if ($image === false) {
            throw new Exception('File gambar tidak dapat dibaca.');
        }

        $response = Http::timeout(30)
            ->acceptJson()
            ->attach('image', $image, $fileName)
            ->post($url . '/extract');

        if (! $response->successful()) {
            throw new Exception(
                'Server Flask menolak gambar: ' .
                $response->json('message', 'Terjadi kesalahan.')
            );
        }

        $features = $response->json('features');

        if (! is_array($features) || count($features) !== 512) {
            throw new Exception('Jumlah fitur dari Python tidak sama dengan 512.');
        }

        foreach ($features as $feature) {
            if (! is_int($feature) && ! is_float($feature)) {
                throw new Exception('Respons server Flask berisi fitur yang tidak valid.');
            }
        }

        return $features;
    }

    public function cosineSimilarity(array $a, array $b): float
    {
        $dotProduct = 0;
        $normA = 0;
        $normB = 0;

        foreach ($a as $i => $nilaiA) {
            $nilaiB = $b[$i] ?? 0;

            $dotProduct += $nilaiA * $nilaiB;
            $normA += $nilaiA * $nilaiA;
            $normB += $nilaiB * $nilaiB;
        }

        if ($normA == 0 || $normB == 0) {
            return 0;
        }

        return $dotProduct / (sqrt($normA) * sqrt($normB));
    }
}