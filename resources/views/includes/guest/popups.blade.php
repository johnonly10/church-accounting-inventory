{{-- jQuery, Bootstrap and SweetAlert. Include it only on public pages with popups, tooltips or messages. --}}
@once
    @push('scripts')
        <script src="{{ asset('js/jquery1-3.4.1.min.js') }}"></script>
        <script src="{{ asset('js/popper.min.js') }}"></script>
        <script src="{{ asset('js/bootstrap.min.js') }}"></script>
        @vite(['resources/js/app.js'])
    @endpush
@endonce
