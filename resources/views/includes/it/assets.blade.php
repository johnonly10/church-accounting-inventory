@push('styles')
    <link rel="stylesheet" href="{{ asset('css/staff/tickets.css') }}?v={{ @filemtime(public_path('css/staff/tickets.css')) }}">
@endpush

@push('scripts')
    <script src="{{ asset('js/staff/tickets.js') }}?v={{ @filemtime(public_path('js/staff/tickets.js')) }}"></script>
@endpush
