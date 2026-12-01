<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pawly - Выбор стартового набора</title>
    @vite(['resources/css/style-recommendations.css', 'resources/js/app.js'])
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
                    <div class="kit-box" data-ids='@json($form->things->pluck("thingID"))'>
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
            <img src="{{ asset('img/arrow-left.svg') }}" alt="<-" class="back-arrow"> Назад
        </a>
    </div>
</body>
</html>
