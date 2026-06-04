document.addEventListener('DOMContentLoaded', () => {
    const analyticsCanvas = document.getElementById('analyticsChart');

    if (analyticsCanvas && typeof Chart !== 'undefined') {
        const analyticsCtx = analyticsCanvas.getContext('2d');

        new Chart(analyticsCtx, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul'],
                datasets: [
                    {
                        label: 'Visitors',
                        data: [800, 1200, 1000, 1500, 1800, 2200, 2500],
                        borderColor: '#6366f1',
                        backgroundColor: 'rgba(99, 102, 241, 0.12)',
                        tension: 0.35,
                        fill: true
                    },
                    {
                        label: 'Page Views',
                        data: [1200, 1800, 1500, 2200, 2500, 3000, 3200],
                        borderColor: '#10b981',
                        backgroundColor: 'rgba(16, 185, 129, 0.10)',
                        tension: 0.35,
                        fill: true
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top'
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(255, 255, 255, 0.08)'
                        }
                    },
                    x: {
                        grid: {
                            color: 'rgba(255, 255, 255, 0.08)'
                        }
                    }
                }
            }
        });
    }
});
