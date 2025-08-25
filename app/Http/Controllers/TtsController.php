<?php

namespace App\Http\Controllers;

use App\Services\ElevenLabsTtsService;
use Illuminate\Http\Request;

class TtsController extends Controller
{
    public function __construct(private ElevenLabsTtsService $tts) {}

    public function index()
    {
        return view('tts.index');
    }

    public function generate(Request $request)
    {
        $data = $request->validate([
            'text' => 'required|string|min:2|max:5000',
        ], [
            'text.required' => 'Digite um texto para converter.',
        ]);

        try {
            $relativePath = $this->tts->synthesize($data['text']); // ex.: tts/arquivo.mp3
            $audioUrl = asset('storage/' . $relativePath);

            return back()
                ->with('audio_url', $audioUrl)
                ->withInput();
        } catch (\Throwable $e) {
            report($e);
            return back()
                ->with('error', $e->getMessage())
                ->withInput();
        }
    }
}
