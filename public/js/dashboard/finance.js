// Runs after the page's modules, where ApexCharts is loaded.
window.addEventListener('load', function () {
    'use strict';

    const box = document.getElementById('finance-trend');
    if (!box || !window.ApexCharts) return;

    const trend = JSON.parse(box.dataset.trend);
    const peso = new Intl.NumberFormat('en-PH', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    const short = new Intl.NumberFormat('en-PH', { notation: 'compact', maximumFractionDigits: 1 });

    new ApexCharts(box, {
        chart: {
            type: 'bar',
            height: 300,
            fontFamily: 'inherit',
            toolbar: { show: false },
            zoom: { enabled: false },
            animations: { enabled: false }
        },
        series: [
            { name: 'Revenue', data: trend.revenue },
            { name: 'Expenses', data: trend.expenses }
        ],
        colors: ['#4f46e5', '#ea580c'],
        plotOptions: { bar: { columnWidth: '55%', borderRadius: 4, borderRadiusApplication: 'end' } },
        stroke: { show: true, width: 2, colors: ['#ffffff'] },
        fill: { opacity: 1 },
        dataLabels: { enabled: false },
        legend: { position: 'top', horizontalAlign: 'left', labels: { colors: '#374151' } },
        grid: { borderColor: '#e5e7eb' },
        xaxis: {
            categories: trend.labels,
            axisTicks: { show: false },
            axisBorder: { color: '#d1d5db' },
            labels: { rotate: 0, hideOverlappingLabels: true, style: { colors: '#6b7280' } }
        },
        yaxis: {
            labels: {
                style: { colors: '#6b7280' },
                formatter: function (value) { return '₱' + short.format(value); }
            }
        },
        responsive: [{
            breakpoint: 768,
            options: {
                plotOptions: { bar: { columnWidth: '80%', borderRadius: 2 } },
                stroke: { width: 1 },
                xaxis: { labels: { rotate: -45, rotateAlways: true, style: { fontSize: '10px' } } }
            }
        }],
        tooltip: {
            shared: true,
            intersect: false,
            y: { formatter: function (value) { return '₱' + peso.format(value); } }
        }
    }).render();
});
