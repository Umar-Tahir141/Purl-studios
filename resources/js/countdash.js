async function loadDashboardData() {
    try {
        const response = await fetch('/dashboard/data', {
            headers: {
                'Accept': 'application/json'
            }
        });

        const data = await response.json();

        // Sidebar
        document.getElementById('sidebarUserName').textContent =
            data.user.name;

        document.getElementById('sidebarUserEmail').textContent =
            data.user.email;

        // Counts
        document.getElementById('productsCount').textContent =
            data.counts.products;

        document.getElementById('quotationsCount').textContent =
            data.counts.quotations;

        document.getElementById('samplesCount').textContent =
            data.counts.samples;

        document.getElementById('productionCount').textContent =
            data.counts.production;

    } catch (error) {
        console.error(error);
    }
}

loadDashboardData();