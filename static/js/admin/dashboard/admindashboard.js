document.addEventListener('DOMContentLoaded', () => {
    const productCountElem = document.getElementById('product-count');
    const totalCountElem = document.getElementById('total-count'); // This will show client count
    const regularProductBtn = document.getElementById('regular-product-btn');
    const totalUserBtn = document.getElementById('total-user-btn');

    const regularTable = document.getElementById('regular-product-table');
    const userTable = document.getElementById('user-table'); // This will display clients

    const regularTableBody = document.getElementById('product-table-body');
    const clientTableBody = document.getElementById('user-table-body'); // Renamed logically

    let clients = [];

    // Fetch both products and clients in parallel
    Promise.all([
        fetch('/app/model/dbfetch.php?function=' + fetchProductsUrl).then(res => res.json()),
        fetch('/app/model/dbfetch.php?function=' + fetchClient).then(res => res.json())
    ])
    .then(([productsData, clientsData]) => {
        const products = productsData.data || productsData || [];
        const rawClients = clientsData.data || clientsData || [];

        // Update counts
        productCountElem.textContent = products.length;
        totalCountElem.textContent = rawClients.length;

        // Store clients globally
        clients = rawClients.map(client => ({
            client_id: client.client_id,
            client_name: client.client_name || 'Unnamed Client',
            image: client.image || '',
           
        }));

        // Render both tables
        renderRegularProductsTable(products);
        renderClientsTable(clients);

        // Show clients table by default
        showTable(userTable);
    })
    .catch(error => {
        console.error('Error fetching dashboard data:', error);
        productCountElem.textContent = '0';
        totalCountElem.textContent = '0';
        regularTableBody.innerHTML = '<tr><td colspan="4">Error loading products</td></tr>';
        clientTableBody.innerHTML = '<tr><td colspan="4">Error loading clients</td></tr>';
    });

    // Tab switching logic
    function showTable(tableToShow) {
        regularTable.style.display = 'none';
        userTable.style.display = 'none';

        regularProductBtn.classList.remove('active');
        totalUserBtn.classList.remove('active');

        tableToShow.style.display = 'block';

        if (tableToShow === regularTable) {
            regularProductBtn.classList.add('active');
        } else if (tableToShow === userTable) {
            totalUserBtn.classList.add('active');
        }
    }

    regularProductBtn.addEventListener('click', () => showTable(regularTable));
    totalUserBtn.addEventListener('click', () => showTable(userTable));

    // Render Regular Products Table
    function renderRegularProductsTable(products) {
        regularTableBody.innerHTML = '';

        if (products.length === 0) {
            regularTableBody.innerHTML = '<tr><td colspan="4">No products found.</td></tr>';
            return;
        }

        products.forEach((product, index) => {
            const row = document.createElement('tr');
            const name = product.product_name || '-';
            const desc = product.product_description || '-';
            const image = product.product_image || '/static/images/no-image.png'; // fallback

            row.innerHTML = `
                <td>${index + 1}</td>
                <td><img src="${image}" alt="${name}" width="50" height="50" style="object-fit: cover; border-radius: 4px;"></td>
                <td>${name}</td>
                <td class="col-description">${desc}</td>
            `;
            regularTableBody.appendChild(row);
        });
    }

    // Render Clients Table (replaces old "users" table)
    function renderClientsTable(clientsList) {
        clientTableBody.innerHTML = '';

        if (clientsList.length === 0) {
            clientTableBody.innerHTML = '<tr><td colspan="4">No clients found.</td></tr>';
            return;
        }

        clientsList.forEach((client, index) => {
            const row = document.createElement('tr');
            const image = client.image || '/static/images/no-image.png';

            row.innerHTML = `
                <td>${index + 1}</td>
                <td><img src="${image}" alt="${client.client_name}" width="50" height="50" style="object-fit: cover; border-radius: 4px;"></td>
                <td>${client.client_name.toUpperCase()}</td>
            `;
            clientTableBody.appendChild(row);
        });
    }
});