<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class TtsService
{
    public function synthesize(string $text, string $lang = 'pt-br'): string
    {
        $apiKey = config('services.voicerss.key');
        if (!$apiKey) {
            throw new \RuntimeException('Chave da API não configurada.');
        }

        $response = Http::asForm()->post('https://api.voicerss.org/', [
            'key' => $apiKey,
            'hl'  => $lang,
            'src' => $text,
            'c'   => 'MP3',
            'f'   => '44khz_16bit_stereo',
        ]);

        if (!$response->ok()) {
            throw new \RuntimeException('Falha HTTP: '.$response->status());
        }

        $body = $response->body();
        if (str_starts_with($body, 'ERROR')) {
            throw new \RuntimeException($body);
        }

        $filename = Str::uuid().'.mp3';
        $path = "tts/{$filename}";

        Storage::disk('public')->put($path, $body);

        return Storage::url($path);
    }
}