<!doctype html>
<html lang="pt-br">
<head>
  <meta charset="utf-8">
  <title>TTS com ElevenLabs</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <style>
    body { font-family: Arial, sans-serif; max-width: 720px; margin: 24px auto; padding: 0 12px; }
    textarea { width: 100%; min-height: 140px; padding: 8px; }
    .msg { padding: 10px; border-radius: 6px; margin: 12px 0; }
    .erro { background: #ffe6e6; border: 1px solid #ffb3b3; }
    .ok { background: #e6ffea; border: 1px solid #b3ffbf; }
    button { padding: 10px 16px; cursor: pointer; }
  </style>
</head>
<body>
  <h1>Text-to-Speech (ElevenLabs)</h1>

  @if ($errors->any())
    <div class="msg erro">
      <ul style="margin:0;padding-left:18px;">
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  @if (session('error'))
    <div class="msg erro">{{ session('error') }}</div>
  @endif

  @if (session('audio_url'))
    <div class="msg ok">Áudio gerado com sucesso!</div>
    <audio controls src="{{ session('audio_url') }}" style="width:100%;"></audio>
    <p><a href="{{ session('audio_url') }}" download>Baixar MP3</a></p>
  @endif

  <form action="{{ url('/tts') }}" method="POST">
    @csrf
    <label for="text">Digite o texto:</label><br>
    <textarea id="text" name="text" placeholder="Escreva algo em português para ouvir..." required>{{ old('text') }}</textarea><br><br>
    <button type="submit">Gerar Áudio</button>
  </form>
</body>
</html>
