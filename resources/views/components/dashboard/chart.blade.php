{{--
    A chart and, for screen readers and exact numbers, the same data as a table.

    id       element the page's chart script looks for
    data     ['labels' => [...], 'series name' => [...], ...]
    columns  ['series name' => 'Heading', ...]
    money    show the numbers as pesos
--}}
@props(['id', 'data', 'columns', 'label', 'period' => 'Month', 'money' => false, 'short' => false])

@php
    // Short month names fit under narrow charts. The table keeps the full ones.
    $chart = $short ? ['labels' => array_map(fn($text) => substr($text, 0, 3), $data['labels'])] + $data : $data;
@endphp

@once
    @push('scripts')
        @vite('resources/js/components/charts.js')
    @endpush
@endonce

<div id="{{ $id }}" data-trend="{{ json_encode($chart) }}" role="img"
    aria-label="{{ $label }}. The same numbers are in the table below."></div>

<details class="mt-2">
    <summary class="staff-muted">Show as a table</summary>
    <table class="table mt-2">
        <thead>
            <tr>
                <th>{{ $period }}</th>
                @foreach ($columns as $heading)
                    <th class="staff-amount">{{ $heading }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @foreach ($data['labels'] as $i => $text)
                <tr>
                    <td>{{ $text }}</td>
                    @foreach ($columns as $key => $heading)
                        <td class="staff-amount">{{ $money ? '₱' . number_format($data[$key][$i], 2) : $data[$key][$i] }}</td>
                    @endforeach
                </tr>
            @endforeach
        </tbody>
    </table>
</details>
