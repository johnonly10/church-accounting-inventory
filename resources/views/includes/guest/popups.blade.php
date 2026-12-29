{{-- Only for public pages with scripts that use window.Alerts --}}
@once
    @push('scripts')
        @vite('resources/js/app.js')
    @endpush
@endonce
