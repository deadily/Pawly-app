document.addEventListener('DOMContentLoaded', () => {
    const kitBoxes = document.querySelectorAll('.kit-box');
    const container = document.getElementById('hidden-inputs');

    if (!kitBoxes.length || !container) return;

    kitBoxes.forEach((boxElement) => {
        boxElement.addEventListener('click', () => {
            const wasSelected = boxElement.classList.contains('selected');

            kitBoxes.forEach((box) => box.classList.remove('selected'));
            container.innerHTML = '';

            if (!wasSelected) {
                boxElement.classList.add('selected');
                const ids = JSON.parse(boxElement.dataset.ids || '[]');
                ids.forEach((id) => {
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = 'thing_ids[]';
                    input.value = id;
                    container.appendChild(input);
                });
            }
        });
    });
});
