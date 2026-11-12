document.addEventListener('DOMContentLoaded', () => {
    const form = document.querySelector('[data-review-form]');
    if (!form) {
        return;
    }

    form.addEventListener('submit', (event) => {
        const autor = form.querySelector('[name="autor"]');
        const ocena = form.querySelector('[name="ocena"]');
        const tresc = form.querySelector('[name="tresc"]');
        const messages = [];

        if (!autor.value.trim() || autor.value.trim().length < 2) {
            messages.push('Podaj imię lub nick (min. 2 znaki).');
        }

        const score = Number(ocena.value);
        if (!Number.isInteger(score) || score < 1 || score > 10) {
            messages.push('Ocena musi być liczbą od 1 do 10.');
        }

        if (tresc.value.trim().length < 10) {
            messages.push('Recenzja powinna mieć co najmniej 10 znaków.');
        }

        if (messages.length > 0) {
            event.preventDefault();
            let box = form.querySelector('.js-errors');
            if (!box) {
                box = document.createElement('div');
                box.className = 'errors js-errors';
                form.prepend(box);
            }
            box.innerHTML = messages.map((m) => `<p>${m}</p>`).join('');
        }
    });
});
