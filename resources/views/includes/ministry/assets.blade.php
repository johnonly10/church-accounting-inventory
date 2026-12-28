@push('styles')
    <link rel="stylesheet" href="{{ asset('css/staff/ministry.css') }}?v={{ @filemtime(public_path('css/staff/ministry.css')) }}">
@endpush

@push('scripts')
    <script src="{{ asset('js/staff/ministry.js') }}?v={{ @filemtime(public_path('js/staff/ministry.js')) }}"></script>
@endpush
