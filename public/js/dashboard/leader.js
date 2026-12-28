// Runs after the page's modules, where ApexCharts is loaded.
window.addEventListener('load', function () {
    'use strict';

    const box = document.getElementById('leader-trend');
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
        series: [
            { name: 'Lessons finished', data: trend.lessons },
            { name: 'Quizzes taken', data: trend.quizzes }
        ],
        colors: ['#4f46e5', '#ea580c'],
        plotOptions: { bar: { columnWidth: '45%', borderRadius: 4, borderRadiusApplication: 'end' } },
        stroke: { show: true, width: 2, colors: ['#ffffff'] },
        fill: { opacity: 1 },
        dataLabels: { enabled: false },
        legend: { position: 'top', horizontalAlign: 'left', labels: { colors: '#374151' } },
        grid: { borderColor: '#e5e7eb' },
        xaxis: {
            categories: trend.labels,
            axisTicks: { show: false },
            axisBorder: { color: '#d1d5db' },
            labels: {
                rotate: 0,
                style: { colors: '#6b7280' },
                // On a phone there is no room for the year next to each month.
                formatter: function (label) { return window.innerWidth < 768 ? String(label).replace(/ \d{4}$/, '') : label; }
            }
        },
        yaxis: {
            min: 0,
            forceNiceScale: true,
            labels: {
                style: { colors: '#6b7280' },
                formatter: function (value) { return Number.isInteger(value) ? value : ''; }
            }
        },
        responsive: [{
            breakpoint: 768,
            options: {
                plotOptions: { bar: { columnWidth: '80%', borderRadius: 2 } },
                stroke: { width: 1 },
                xaxis: { labels: { style: { fontSize: '10px' } } }
            }
        }],
        tooltip: { shared: true, intersect: false }
    }).render();
});
