<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ElevenLabsTtsService
{
    public function synthesize(string $text, ?string $voiceId = null, ?string $modelId = null): string
    {
        $apiKey  = config('services.elevenlabs.key');
        $voiceId = $voiceId ?? config('services.elevenlabs.voice_id');
        $modelId = $modelId ?? config('services.elevenlabs.model_id', 'eleven_multilingual_v2');

        if (!$apiKey) {
            throw new \RuntimeException('Faltando ELEVENLABS_API_KEY no .env');
        }

        $url = "https://api.elevenlabs.io/v1/text-to-speech/{$voiceId}";

        $payload = [
            'text'       => $text,
            'model_id'   => $modelId,
            'voice_settings' => [
                'stability'         => 0.5,
                'similarity_boost'  => 0.6,
                'style'             => 0.0,
                'use_speaker_boost' => true,
            ],
            // Opcional: 'output_format' => 'mp3_44100_128',
        ];

        $response = Http::withHeaders([
                'xi-api-key'   => $apiKey,
                'Accept'       => 'audio/mpeg',
                'Content-Type' => 'application/json',
            ])->post($url, $payload);

        if (!$response->ok()) {
            // Se vier JSON de erro
            $msg = $response->json('detail') ?? $response->json('message') ?? $response->body();
            throw new \RuntimeException("Erro na API ElevenLabs: " . $msg);
        }

        // Salva o MP3 em storage/app/public/tts
        $filename = Str::uuid() . '.mp3';
        Storage::disk('public')->put("tts/{$filename}", $response->body());

        // Retorna caminho relativo dentro do disco 'public'
        return "tts/{$filename}";
    }
}
