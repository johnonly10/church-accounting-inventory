@extends('layouts.staff')

@php
    // Seven largest groups, and the rest together.
    $topAndOther = fn($rows) => $rows->count() <= 8
        ? $rows
        : $rows->take(7)->push(['label' => 'Other', 'amount' => $rows->skip(7)->sum('amount')]);
@endphp

@section('content')
    <div class="container-fluid p-0">
        <x-page-title title="Finance Dashboard" active="Finance" />

        <div class="staff-dash-bar">
            <div>
                <nav class="staff-period" aria-label="Period">
                    @foreach (['weekly' => 'This week', 'monthly' => 'This month', 'yearly' => 'This year'] as $key => $label)
                        <a href="{{ route('staff.finance-dashboard.index', ['period' => $key]) }}" @class(['is-current' => $period === $key])
                            @if ($period === $key) aria-current="page" @endif>{{ $label }}</a>
                    @endforeach
                </nav>
                <span class="staff-muted">{{ $currentStart->format('M j') }} to {{ $currentEnd->format('M j, Y') }}</span>
            </div>
            <div>
                <a href="{{ route('staff.expenses.create') }}" class="staff-btn staff-btn--plain"><i class="fas fa-plus"></i> Add Expense</a>
                <a href="{{ route('staff.revenues.create') }}" class="staff-btn staff-btn--primary"><i class="fas fa-plus"></i> Add Revenue</a>
            </div>
        </div>

        <div class="staff-stats">
            <div class="staff-stat"><span>Revenue</span><strong>₱{{ number_format($currentRevenue, 2) }}</strong></div>
            <div class="staff-stat"><span>Expenses</span><strong>₱{{ number_format($currentExpenses, 2) }}</strong></div>
            <div class="staff-stat"><span>Savings</span>
                <strong @class(['staff-negative' => $savings < 0])>{{ $savings < 0 ? '-' : '' }}₱{{ number_format(abs($savings), 2) }}</strong>
            </div>
            <div class="staff-stat"><span>Collections</span><strong>{{ number_format($currentCollections) }}</strong></div>
        </div>

        <section class="white_card staff-card mb_20">
            <x-white-card-header title="Revenue and expenses" :subTitle="$period === 'yearly' ? 'By month' : 'By day'" />
            <div class="white_card_body">
                <div id="finance-trend" data-trend="{{ json_encode($trend) }}" role="img"
                    aria-label="Revenue and expenses {{ $period === 'yearly' ? 'by month' : 'by day' }}. The same numbers are in the table below."></div>

                <details class="mt-2">
                    <summary class="staff-muted">Show as a table</summary>
                    <table class="table mt-2">
                        <thead>
                            <tr>
                                <th>{{ $period === 'yearly' ? 'Month' : 'Day' }}</th>
                                <th class="staff-amount">Revenue</th>
                                <th class="staff-amount">Expenses</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($trend['labels'] as $i => $label)
                                <tr>
                                    <td>{{ $label }}</td>
                                    <td class="staff-amount">₱{{ number_format($trend['revenue'][$i], 2) }}</td>
                                    <td class="staff-amount">₱{{ number_format($trend['expenses'][$i], 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </details>
            </div>
        </section>

        <div class="staff-columns mb_20">
            <section class="white_card staff-card">
                <x-white-card-header title="Revenue by type" subTitle="" />
                <div class="white_card_body">
                    @if ($revenueByType->isEmpty())
                        <p class="staff-empty">Nothing recorded for this period.</p>
                    @else
                        <ul class="staff-bars" style="--bar: #4f46e5">
                            @foreach ($topAndOther($revenueByType) as $row)
                                <li>
                                    <div><span>{{ $row['label'] }}</span><strong>₱{{ number_format($row['amount'], 2) }}</strong></div>
                                    <span class="staff-bars__track"><i style="width: {{ round($row['amount'] / max($revenueByType->max('amount'), $row['amount'], 1) * 100, 1) }}%"></i></span>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </section>

            <section class="white_card staff-card">
                <x-white-card-header title="Expenses by category" subTitle="" />
                <div class="white_card_body">
                    @if ($expensesByCategory->isEmpty())
                        <p class="staff-empty">Nothing recorded for this period.</p>
                    @else
                        <ul class="staff-bars" style="--bar: #ea580c">
                            @foreach ($topAndOther($expensesByCategory) as $row)
                                <li>
                                    <div><span>{{ $row['label'] }}</span><strong>₱{{ number_format($row['amount'], 2) }}</strong></div>
                                    <span class="staff-bars__track"><i style="width: {{ round($row['amount'] / max($expensesByCategory->max('amount'), $row['amount'], 1) * 100, 1) }}%"></i></span>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </section>
        </div>

        <div class="staff-columns">
            <section class="white_card staff-card">
                <x-white-card-header title="Latest revenue" subTitle="" />
                <div class="white_card_body">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Name</th>
                                <th class="staff-amount">Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($recentRevenues as $revenue)
                                <tr>
                                    <td>{{ $revenue->revenueCollection->collection_date->format('M j, Y') }}</td>
                                    <td>{{ $revenue->name ?: $revenue->revenueType->name }}</td>
                                    <td class="staff-amount">₱{{ number_format($revenue->amount, 2) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="staff-empty">Nothing recorded for this period.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    <a href="{{ route('staff.revenues.index') }}" class="staff-btn staff-btn--link mt-2">See all</a>
                </div>
            </section>

            <section class="white_card staff-card">
                <x-white-card-header title="Latest expenses" subTitle="" />
                <div class="white_card_body">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Name</th>
                                <th class="staff-amount">Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($recentExpenses as $expense)
                                <tr>
                                    <td>{{ $expense->date->format('M j, Y') }}</td>
                                    <td>{{ $expense->name }}</td>
                                    <td class="staff-amount">₱{{ number_format($expense->amount, 2) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="staff-empty">Nothing recorded for this period.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    <a href="{{ route('staff.expenses.index') }}" class="staff-btn staff-btn--link mt-2">See all</a>
                </div>
            </section>
        </div>

        <x-sweet-alert entity="Dashboard" />
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('js/dashboard/finance.js') }}?v={{ @filemtime(public_path('js/dashboard/finance.js')) }}" defer></script>
@endpush
