<!DOCTYPE html>
<html>
<head>
    <title>Text-to-Speech Laravel</title>
</head>
<body>
    <h1>Text-to-Speech com ElevenLabs</h1>
    <form method="POST" action="/tts">
        @csrf
        <textarea name="text" rows="5" cols="50" placeholder="Digite o texto aqui"></textarea><br><br>
        <button type="submit">Gerar Áudio</button>
    </form>
</body>
</html>