<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: sans-serif; color: #2d0a1a; }
        .count { font-size: 24px; color: #d63384; font-weight: bold; }
    </style>
</head>
<body>
    <h1>Еженедельный отчет</h1>
    <p>Здравствуйте, {{ $user->name }}!</p>
    
    <p>За прошедшую неделю в системе появилось:</p>
    <div class="count">{{ $newThingsCount }} новых вещей</div>
    
    <p>Текущее состояние вашего инвентаря можно проверить в личном кабинете.</p>
    
    <a href="{{ url('/things') }}" style="background: #85144b; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;">
        Перейти к вещам
    </a>
</body>
</html>