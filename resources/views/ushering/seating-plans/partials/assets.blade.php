@push('styles')
    <link rel="stylesheet" href="{{ asset('css/staff/seating.css') }}?v={{ @filemtime(public_path('css/staff/seating.css')) }}">
@endpush

@push('scripts')
    <script src="{{ asset('js/staff/seating.js') }}?v={{ @filemtime(public_path('js/staff/seating.js')) }}"></script>
@endpush
