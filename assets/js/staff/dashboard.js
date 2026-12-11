// Sales Chart
const ctx = document.getElementById('salesChart').getContext('2d');
new Chart(ctx, {
    type: 'line',
    data: {
        labels: typeof dashboardLabels !== 'undefined' ? dashboardLabels : [],
        datasets: [{
            label: (typeof dashboardSalesFilter !== 'undefined' ? dashboardSalesFilter : '') + ' Sales (₱)',
            data: typeof dashboardSales !== 'undefined' ? dashboardSales : [],
            borderColor: '#4a7c59',
            backgroundColor: 'rgba(74, 124, 89, 0.1)',
            fill: true,
            tension: 0.4,
            borderWidth: 2
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
            y: {
                beginAtZero: true,
                ticks: { 
                    callback: value => '₱' + value.toLocaleString()
                },
                grid: {
                    color: 'rgba(0, 0, 0, 0.05)'
                }
            },
            x: {
                grid: {
                    display: false
                }
            }
        },
        plugins: {
            tooltip: {
                callbacks: {
                    label: function(context) {
                        return '₱' + context.parsed.y.toLocaleString();
                    }
                }
            }
        }
    }
});

// Profit Pie Chart
const pieCtx = document.getElementById('profitPieChart').getContext('2d');
new Chart(pieCtx, {
    type: 'pie',
    data: {
        labels: ['Profit', 'Expense'],
        datasets: [{
            data: [
                typeof dashboardProfit !== 'undefined' ? dashboardProfit : 0,
                typeof dashboardExpense !== 'undefined' ? dashboardExpense : 0
            ],
            backgroundColor: ['#4a7c59', '#FF6B6B'],
            borderColor: ['#3a6a49', '#e05a5a'],
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                position: 'bottom'
            },
            tooltip: {
                callbacks: {
                    label: function(context) {
                        let value = context.parsed;
                        return context.label + ': ₱' + value.toLocaleString();
                    }
                }
            }
        }
    }
});