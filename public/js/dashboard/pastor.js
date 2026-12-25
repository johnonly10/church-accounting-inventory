// Runs after the page's modules, where ApexCharts is loaded.
window.addEventListener('load', function () {
    'use strict';

    const box = document.getElementById('pastor-users');
    if (!box || !window.ApexCharts) return;

    const trend = JSON.parse(box.dataset.trend);

    new ApexCharts(box, {
        chart: {
            type: 'bar',
            height: 280,
            fontFamily: 'inherit',
            toolbar: { show: false },
            zoom: { enabled: false },
            animations: { enabled: false }
        },
        series: [{ name: 'New users', data: trend.users }],
        colors: ['#4f46e5'],
        plotOptions: { bar: { columnWidth: '35%', borderRadius: 4, borderRadiusApplication: 'end' } },
        fill: { opacity: 1 },
        dataLabels: { enabled: false },
        grid: { borderColor: '#e5e7eb' },
        xaxis: {
            categories: trend.labels,
            axisTicks: { show: false },
            axisBorder: { color: '#d1d5db' },
            labels: { rotate: 0, style: { colors: '#6b7280' } }
        },
        yaxis: {
            min: 0,
            forceNiceScale: true,
            labels: {
                style: { colors: '#6b7280' },
                formatter: function (value) { return Number.isInteger(value) ? value : ''; }
            }
        }
    }).render();
});
