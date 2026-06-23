// Admin Dashboard Charting Functions

document.addEventListener('DOMContentLoaded', () => {
    // 1. Sales Overview Chart (Line Chart)
    const salesChartEl = document.getElementById('adminSalesChart');
    if (salesChartEl) {
        const salesData = JSON.parse(salesChartEl.dataset.sales);
        const ctx = salesChartEl.getContext('2d');
        
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                datasets: [{
                    label: 'Monthly Revenue ($)',
                    data: salesData,
                    borderColor: '#ff7597',
                    backgroundColor: 'rgba(255, 117, 151, 0.1)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: '#ff7597',
                    pointBorderColor: '#ffffff',
                    pointHoverRadius: 7
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { color: 'rgba(0, 0, 0, 0.05)' }
                    },
                    x: {
                        grid: { display: false }
                    }
                }
            }
        });
    }

    // 2. Categories Distribution Chart (Doughnut Chart)
    const catChartEl = document.getElementById('adminCategoriesChart');
    if (catChartEl) {
        const labels = JSON.parse(catChartEl.dataset.labels);
        const counts = JSON.parse(catChartEl.dataset.counts);
        const ctx = catChartEl.getContext('2d');

        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: labels,
                datasets: [{
                    data: counts,
                    backgroundColor: [
                        '#ff7597', '#ffd700', '#7a5c8f', '#ff8fa9', 
                        '#e5c158', '#a684bf', '#ff547d', '#bbaab0'
                    ],
                    borderWidth: 2,
                    borderColor: '#ffffff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { boxWidth: 12, padding: 15 }
                    }
                },
                cutout: '65%'
            }
        });
    }
});
