// Wait for DOM to be fully loaded
document.addEventListener('DOMContentLoaded', function() {
    // Sales Chart
    const salesFilterForm = document.getElementById('salesFilterForm');
    if (salesFilterForm) {
        const salesFilterSelect = salesFilterForm.querySelector('select[name="sales_filter"]');
        salesFilterSelect.addEventListener('change', function() {
            salesFilterForm.submit();
        });
    }

    const ctx = document.getElementById('salesChart');
    if (ctx) {
        const salesChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: JSON.parse(ctx.getAttribute('data-labels')),
                datasets: [{
                    label: ctx.getAttribute('data-label'),
                    data: JSON.parse(ctx.getAttribute('data-sales')),
                    borderColor: '#4a7c59',
                    backgroundColor: 'rgba(74, 124, 89, 0.1)',
                    fill: true,
                    tension: 0.3,
                    borderWidth: 3,
                    pointBackgroundColor: '#4a7c59',
                    pointRadius: 4,
                    pointHoverRadius: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { 
                        position: 'top',
                        labels: {
                            usePointStyle: true,
                            padding: 20
                        }
                    },
                    tooltip: {
                        callbacks: { 
                            label: (context) => '₱' + context.raw.toLocaleString(),
                            title: (context) => context[0].label
                        },
                        displayColors: false,
                        backgroundColor: '#2f4f4f',
                        titleFont: { size: 14 },
                        bodyFont: { size: 14, weight: 'bold' },
                        padding: 12,
                        cornerRadius: 8
                    }
                },
                scales: {
                    y: { 
                        beginAtZero: true,
                        ticks: { 
                            callback: (value) => '₱' + value,
                            padding: 10
                        },
                        grid: { 
                            drawBorder: false,
                            color: 'rgba(0,0,0,0.05)'
                        }
                    },
                    x: { 
                        grid: { 
                            display: false,
                            drawBorder: false
                        }
                    }
                },
                elements: {
                    line: {
                        tension: 0.3
                    }
                }
            }
        });
    }

    // Profit Pie Chart
    const pieCtx = document.getElementById('profitPieChart');
    if (pieCtx) {
        new Chart(pieCtx, {
            type: 'doughnut',
            data: {
                labels: ['Profit', 'Expense'],
                datasets: [{
                    data: [
                        parseFloat(pieCtx.getAttribute('data-profit')) || 0,
                        parseFloat(pieCtx.getAttribute('data-expense')) || 0
                    ],
                    backgroundColor: ['#4a7c59', '#FF6B6B'],
                    borderColor: ['#e3f0e9', '#e3f0e9'],
                    borderWidth: 3,
                    hoverOffset: 10
                }]
            },
            options: {
                responsive: true,
                cutout: '70%',
                plugins: {
                    legend: { 
                        position: 'bottom',
                        labels: {
                            usePointStyle: true,
                            padding: 20,
                            font: { size: 12 }
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: (context) => {
                                const label = context.label || '';
                                const value = context.raw || 0;
                                const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                const percentage = Math.round((value / total) * 100);
                                return `${label}: ₱${value.toLocaleString()} (${percentage}%)`;
                            }
                        },
                        backgroundColor: '#2f4f4f',
                        bodyFont: { size: 12, weight: 'bold' },
                        padding: 10,
                        cornerRadius: 8
                    }
                }
            }
        });
    }

    // appointment filter
    const appointmentFilterForm = document.getElementById('appointmentFilterForm');
    if (appointmentFilterForm) {
        const appointmentFilterSelect = appointmentFilterForm.querySelector('select[name="appointment_filter"]');
        appointmentFilterSelect.addEventListener('change', function() {
            appointmentFilterForm.submit();
        });
    }
});