@props([
    'entity' => 'null',
])

{{-- Back office pages use the small messages in public/js/staff/dialogs.js. Public pages keep the large popup. --}}
@once
    @if (request()->routeIs('staff.*', 'leader.*', 'pastor.*', 'ushering.*', 'music.*', 'dance.*', 'media.*', 'maintenance.*', 'posterity.*', 'profile.*', 'security.*'))
    @push('scripts')
        <script src="{{ asset('js/staff/dialogs.js') }}?v={{ @filemtime(public_path('js/staff/dialogs.js')) }}"></script>
    @endpush
    @else
    @push('styles')
        @vite('resources/css/components/popups.css')
    @endpush

    @push('scripts')
        <script src="{{ asset('js/components/swal-kit.js') }}?v={{ @filemtime(public_path('js/components/swal-kit.js')) }}"></script>
    @endpush
    @endif
@endonce

@push('scripts')
    @if (Session::has('success'))
        <script>
            $(function() {
                window.SwalKit.success(@json(Session::get('success')));
            });
        </script>
    @endif

    @if (Session::has('error'))
        <script>
            $(function() {
                window.SwalKit.error(@json(Session::get('error')));
            });
        </script>
    @endif

    @if (Session::has('failed'))
        <script>
            $(function() {
                window.SwalKit.error(@json(Session::get('failed')));
            });
        </script>
    @endif

    <script>
        $(function() {
            window.SwalKit.bindArchive(@json($entity));
            window.SwalKit.bindRestore(@json($entity));
            window.SwalKit.bindForceDelete(@json($entity));
        });
    </script>
@endpush
