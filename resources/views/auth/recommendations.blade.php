<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pawly - Выбор стартового набора</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Philosopher', sans-serif;
            background-color: #AAD7F3;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
        }

        .rec-card {
            background: #ffffff;
            width: 100%;
            max-width: 780px;
            border-radius: 20px;
            padding: 45px 50px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.06);
            text-align: center;
        }

        .rec-card h1 {
            font-family: 'Playfair Display', serif;
            font-size: 32px;
            font-weight: 400;
            color: #111;
            line-height: 1.25;
            margin-bottom: 32px;
        }

        .kit-section {
            margin-bottom: 26px;
        }

        .kit-title {
            font-size: 16px;
            color: #333;
            margin-bottom: 12px;
        }

        .kit-box {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
            padding: 16px;
            border-radius: 16px;
            border: 2px solid #eef5fa;
            background-color: #fafdff;
            cursor: pointer;
            transition: all 0.25s ease;
        }

        .kit-box:hover {
            border-color: #8CC5EA;
            background-color: #f3f9fe;
        }

        .kit-box.selected {
            border-color: #6fb2de;
            background-color: #eaf5fc;
            box-shadow: 0 6px 18px rgba(140, 197, 234, 0.35);
        }

        .kit-item {
            background: #ffffff;
            border-radius: 12px;
            padding: 10px;
            height: 125px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.04);
        }

        .kit-item img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
        }

        .btn-continue {
            margin-top: 16px;
            padding: 14px 64px;
            border-radius: 12px;
            border: none;
            background-color: #AAD7F3;
            color: #111;
            font-family: 'Philosopher', sans-serif;
            font-size: 18px;
            cursor: pointer;
            transition: background-color 0.25s ease, transform 0.2s ease;
        }

        .btn-continue:hover {
            background-color: #8CC5EA;
            transform: translateY(-2px);
        }

        .back-wrapper {
            width: 100%;
            max-width: 780px;
            margin-top: 16px;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
            color: #111;
            font-family: 'Playfair Display', serif;
            font-size: 16px;
        }

        @media (max-width: 640px) {
            .rec-card { padding: 28px 20px; }
            .kit-box { grid-template-columns: repeat(2, 1fr); }
        }
    </style>
</head>
<body>

    <div class="rec-card">
        <h1>Выберите стартовый набор для<br>вашей кошки (опционально)</h1>

        <form action="{{ route('pets.recommendations.store', $pet->petID) }}" method="POST" id="kit-form">
            @csrf
            <div id="hidden-inputs"></div>

            @php
                $formTitles = [
                    1 => 'Активная кошка',
                    2 => 'Пассивная кошка',
                    3 => 'Для кошек со слабым пищеварением',
                ];
            @endphp

            @foreach($forms as $form)
                <div class="kit-section">
                    <div class="kit-title">{{ $formTitles[$form->formID] ?? $form->name }}</div>
                    <div class="kit-box" 
                        data-ids='@json($form->things->pluck("thingID"))'
                        onclick="selectKit(this)">
                        @foreach($form->things as $thing)
                            <div class="kit-item" title="{{ $thing->name }} — {{ $thing->description }}">
                                <img src="{{ asset($thing->photo_url) }}" alt="{{ $thing->name }}">
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach


            <button type="submit" class="btn-continue">Продолжить</button>
        </form>
    </div>

    <div class="back-wrapper">
        <a href="{{ route('pet.profile', $pet->petID) }}" class="back-link">
            <img src="{{ asset('img/arrow-left.svg') }}" alt="<-" style="width: 16px;"> Назад
        </a>
    </div>

    <script>
        function selectKit(boxElement) {
            const wasSelected = boxElement.classList.contains('selected');

            // Снимаем выделение со всех наборов
            document.querySelectorAll('.kit-box').forEach(box => box.classList.remove('selected'));
            const container = document.getElementById('hidden-inputs');
            container.innerHTML = '';

            // Если нажали не на уже выбранный — выделяем и добавляем hidden input для каждого из 4 предметов
            if (!wasSelected) {
                boxElement.classList.add('selected');
                const ids = JSON.parse(boxElement.dataset.ids);
                ids.forEach(id => {
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = 'thing_ids[]';
                    input.value = id;
                    container.appendChild(input);
                });
            }
        }
    </script>

</body>
</html>
