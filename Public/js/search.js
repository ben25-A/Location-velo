const input = document.getElementById('search');
const body = document.getElementById('reservations-body');

let timer;
let controller;

input.addEventListener('input', () => {
    clearTimeout(timer);
    timer = setTimeout(search, 300);
});

async function search() {
    // Annule la requête précédente si elle n'est pas finie
    if (controller) {
        controller.abort();
    }
    controller = new AbortController();

    try {
        const response = await fetch(
            '?url=reservations-search&q=' + encodeURIComponent(input.value.trim()),
            { signal: controller.signal }
        );

        if (!response.ok) {
            throw new Error('Erreur serveur');
        }

        body.innerHTML = await response.text();
    } catch (error) {
        if (error.name !== 'AbortError') {
            body.innerHTML = '<tr><td colspan="7">Erreur lors de la recherche.</td></tr>';
        }
    }
}