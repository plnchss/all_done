<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Назначение объекта — ВЕЩИ.КОМ</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #2d0a1a;
            background-color: #fcf8f9;
            margin: 0;
            padding: 0;
        }
        .wrapper {
            width: 100%;
            table-layout: fixed;
            background-color: #fcf8f9;
            padding-bottom: 40px;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(45, 10, 26, 0.05);
            margin-top: 40px;
        }
        .header {
            background: linear-gradient(135deg, #2d0a1a 0%, #85144b 100%);
            color: #ffffff;
            padding: 40px 20px;
            text-align: center;
        }
        .header h1 {
            margin: 0;
            font-size: 28px;
            letter-spacing: -1px;
            text-transform: uppercase;
        }
        .content {
            padding: 40px;
        }
        .welcome-text {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 20px;
            color: #85144b;
        }
        .card {
            background: #fff9fb;
            border: 1px solid #fce4ec;
            padding: 25px;
            margin: 25px 0;
            border-radius: 15px;
        }
        .info-row {
            margin-bottom: 12px;
            border-bottom: 1px solid rgba(133, 20, 75, 0.05);
            padding-bottom: 8px;
        }
        .info-label {
            font-size: 12px;
            text-transform: uppercase;
            color: #85144b;
            font-weight: bold;
            display: block;
        }
        .info-value {
            font-size: 16px;
            color: #2d0a1a;
        }
        .btn {
            display: block;
            background: #d63384;
            color: #ffffff !important;
            padding: 15px 25px;
            text-decoration: none;
            border-radius: 12px;
            font-weight: bold;
            text-align: center;
            margin: 30px 0;
            transition: background 0.3s ease;
        }
        .footer {
            text-align: center;
            color: #9e9e9e;
            font-size: 12px;
            padding: 20px;
        }
    </style>
</head>
<body>
    <div class="wrapper">
        <div class="container">
            <div class="header">
                <h1>ВЕЩИ.КОМ</h1>
                <p style="margin: 5px 0 0; opacity: 0.8;">Уведомление системы хранения</p>
            </div>
            
            <div class="content">
                <div class="welcome-text">Здравствуйте, {{ $recipient->name }}!</div>
                
                <p>Вам был назначен новый объект. Теперь вы несете ответственность за его хранение и состояние в рамках нашей системы.</p>
                
                <div class="card">
                    <div class="info-row">
                        <span class="info-label">Объект</span>
                        <span class="info-value"><strong>{{ $thing->name }}</strong></span>
                    </div>
                    
                    @if($thing->description)
                    <div class="info-row">
                        <span class="info-label">Описание</span>
                        <span class="info-value">{{ $thing->description }}</span>
                    </div>
                    @endif
                    
                    <div class="info-row">
                        <span class="info-label">Отправитель (Владелец)</span>
                        <span class="info-value">{{ $owner->name }}</span>
                    </div>
                    
                    <div class="info-row">
                        <span class="info-label">Количество / Место</span>
                        <span class="info-value">{{ $formattedAmount }} — {{ $place->name }}</span>
                    </div>
                    
                    @if($thing->wrnt)
                    <div class="info-row">
                        <span class="info-label">Гарантия действительна до</span>
                        <span class="info-value">{{ $thing->wrnt->format('d.m.Y') }}</span>
                    </div>
                    @endif
                </div>
                
                <p style="font-size: 14px; color: #666;">Пожалуйста, подтвердите получение объекта, проверив его детали в личном кабинете.</p>
                
                <a href="{{ url('/things/' . $thing->id) }}" class="btn">
                    Открыть карточку объекта
                </a>
            </div>
            
            <div class="footer">
                Это автоматическое уведомление.<br>
                Назаренко Полина | Группа 241-3210<br>
                &copy; {{ date('Y') }} Storage System
            </div>
        </div>
    </div>
</body>
</html>