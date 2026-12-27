const compactDate = new Intl.DateTimeFormat('id-ID', { day: 'numeric', month: 'short' });
const currency = new Intl.NumberFormat('id-ID');
const isDate = (label) => /^\d{4}-\d{2}-\d{2}$/.test(label);
const formatLabel = (label) => isDate(label) ? compactDate.format(new Date(`${label}T00:00:00`)) : label;

document.querySelectorAll('canvas[data-chart]').forEach((canvas) => {
    const series = JSON.parse(canvas.dataset.chart);
    const chartLabel = canvas.dataset.chartLabel || '';
    const isCurrency = chartLabel.includes('Pendapatan');
    const labels = series.map((point) => formatLabel(point.label));
    const values = series.map((point) => Number(point.total));
    const formatValue = (value) => isCurrency ? `Rp${currency.format(value)}` : currency.format(value);
    new window.Chart(canvas, {
        type: values.length <= 12 ? 'bar' : 'line',
        data: {
            labels,
            datasets: [{
                data: values,
                backgroundColor: values.length <= 12 ? '#2563eb' : 'transparent',
                borderColor: '#2563eb',
                borderWidth: 2,
                borderRadius: 4,
                barPercentage: 0.55,
                categoryPercentage: 0.7,
                maxBarThickness: 48,
            }],
        },
        options: {
            maintainAspectRatio: false,
            animation: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    displayColors: false,
                    callbacks: { label: (context) => formatValue(context.parsed.y) },
                },
            },
            scales: {
                x: {
                    grid: { display: false },
                    border: { color: 'rgba(18, 59, 114, .12)' },
                    ticks: { color: '#64748b', font: { size: 12 }, maxRotation: 0, autoSkipPadding: 12 },
                },
                y: {
                    beginAtZero: true,
                    grid: { color: 'rgba(18, 59, 114, .08)' },
                    border: { display: false },
                    ticks: {
                        precision: 0,
                        color: '#64748b',
                        font: { size: 12 },
                        callback: (value) => isCurrency ? `Rp${currency.format(value)}` : value,
                    },
                },
            },
        },
    });
});
