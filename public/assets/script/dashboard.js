const ordersChartCanvas = document.querySelector('#orders-chart');

if (ordersChartCanvas) {
    const days = JSON.parse(ordersChartCanvas.dataset.chart);

    new Chart(ordersChartCanvas, {
        type: 'bar',
        data: {
            labels: days.map((day) => day.label),
            datasets: [{
                label: 'Commandes',
                data: days.map((day) => day.order_count),
                backgroundColor: '#2c62cd',
                borderRadius: 4,
                // maxBarThickness: 32,
                // borderWidth: 6,
            }],
        },
        options: {
            maintainAspectRatio: false,
            responsive: true,
            scales: {
                x: {
                    ticks: {
                        autoSkip: true,
                        maxRotation: 0,
                        maxTicksLimit: 8,
                    },
                    grid: {
                        display: false,
                    },
                },
                y: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0,
                        stepSize: 1,
                    },
                },
            },
            plugins: {
                legend: {
                    display: false,
                },
                tooltip: {
                    callbacks: {
                        label(context) {
                            const count = context.parsed.y;
                            return `${count} commande${count === 1 ? '' : 's'}`;
                        },
                    },
                },
            },
        },
    });
}
