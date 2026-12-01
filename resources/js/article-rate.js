const ratingBar = document.getElementById('rating-bar');

if (ratingBar) {
    const paws = ratingBar.querySelectorAll('.paw-icon');
    const statusText = document.getElementById('rating-status');
    const avgText = document.getElementById('avg-rating-text');
    let currentRating = parseInt(ratingBar.dataset.current, 10) || 0;

    function highlightPaws(count, className) {
        paws.forEach((paw) => {
            const val = parseInt(paw.dataset.value, 10);
            paw.classList.toggle(className, val <= count);
        });
    }

    paws.forEach((paw) => {
        paw.addEventListener('mouseenter', () => {
            const hoverVal = parseInt(paw.dataset.value, 10);
            paws.forEach((p) => p.classList.remove('active'));
            highlightPaws(hoverVal, 'hovered');
        });

        paw.addEventListener('mouseleave', () => {
            paws.forEach((p) => p.classList.remove('hovered'));
            highlightPaws(currentRating, 'active');
        });

        paw.addEventListener('click', async () => {
            const selectedRating = parseInt(paw.dataset.value, 10);

            try {
                const response = await fetch(ratingBar.dataset.url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': ratingBar.dataset.csrf,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({ rating: selectedRating }),
                });

                if (response.ok) {
                    const data = await response.json();
                    currentRating = data.rating;
                    ratingBar.dataset.current = currentRating;

                    paws.forEach((p) => p.classList.remove('hovered'));
                    highlightPaws(currentRating, 'active');

                    if (avgText) {
                        avgText.textContent = `(Средняя: ${data.average})`;
                    }
                    if (statusText) {
                        statusText.textContent = `Спасибо! Ваша оценка: ${currentRating} из 5`;
                    }
                }
            } catch (error) {
                console.error('Ошибка при отправке оценки:', error);
            }
        });
    });
}
