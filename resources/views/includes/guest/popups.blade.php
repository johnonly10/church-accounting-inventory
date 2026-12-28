{{-- Only for public pages with popups --}}
@once
    @push('scripts')
        <script src="{{ asset('js/jquery1-3.4.1.min.js') }}"></script>
        <script src="{{ asset('js/popper.min.js') }}"></script>
        <script src="{{ asset('js/bootstrap.min.js') }}"></script>
        @vite(['resources/js/app.js'])
    @endpush
@endonce
