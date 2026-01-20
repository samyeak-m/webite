document.addEventListener('DOMContentLoaded', async function () {

    // Decide limit based on screen size
    function getClientLimit() {
        return window.innerWidth < 768 ? 6 : 20;
    }

    let limit = getClientLimit();

    try {
        const response = await fetch('/app/model/dbfetch.php?function=' + fetchClient);
        if (!response.ok) {
            throw new Error('Network response was not ok: ' + response.statusText);
        }

        let data = await response.json();

        // Filter only displayed clients
        const displayedClients = data.filter(client => client.display == 1);

        // Apply responsive limit
        const limitedClients = displayedClients.slice(0, limit);

        renderClients(limitedClients);

    } catch (error) {
        console.error('Error fetching clients:', error);
        const container = document.getElementById('client-container');
        if (container) {
            container.innerHTML = '<p>Unable to load clients at this time.</p>';
        }
    }

    function renderClients(clients) {
        const clientsContainer = document.getElementById('client-container');
        if (!clientsContainer) return;

        clientsContainer.innerHTML = '';

        if (clients.length === 0) {
            clientsContainer.innerHTML = '<p>No clients found.</p>';
            return;
        }

        clients.forEach(client => {
            clientsContainer.insertAdjacentHTML(
                'beforeend',
                `
                <figure class="client-card">
                    <img 
                        loading="lazy"
                        src="${client.image || 'static/img/no-image.png'}"
                        alt="${client.client_name || 'Client Logo'}"
                        onerror="this.src='static/img/errorimg.png'"
                        class="client-logo">
                    <figcaption class="client-name">
                        ${client.client_name || 'Client Name'}
                    </figcaption>
                </figure>
                `
            );
        });
    }

    // OPTIONAL: re-render on screen resize
    window.addEventListener('resize', () => {
        const newLimit = getClientLimit();
        if (newLimit !== limit) {
            limit = newLimit;
            location.reload(); // simple & safe
        }
    });

});
