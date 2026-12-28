{{--
    Table of a list page: headings, rows, a message when there are none, and page links.

    headings  ['Name', 'Amount' => 'staff-amount']: a heading, or a heading with the class of its column
    rows      what the page lists; give the paginator to get page links
    empty     message when there is nothing to list
    item      what is counted, like 'application', to always show the page links and the total
--}}
@props(['headings', 'rows', 'empty' => 'Nothing found.', 'item' => null])

<div id="ajax-results-container">
    <table class="table">
        <thead>
            <tr>
                @foreach ($headings as $key => $value)
                    @if (is_int($key))
                        <th>{{ $value }}</th>
                    @else
                        <th class="{{ $value }}">{{ $key }}</th>
                    @endif
                @endforeach
            </tr>
        </thead>
        <tbody>
            @if ($rows->isEmpty())
                <tr>
                    <td colspan="{{ count($headings) }}" class="staff-empty">{{ $empty }}</td>
                </tr>
            @else
                {{ $slot }}
            @endif
        </tbody>
    </table>
    @if ($item)
        <x-ui.pager :rows="$rows" :item="$item" />
    @else
        {{ $rows->links() }}
    @endif
</div>
