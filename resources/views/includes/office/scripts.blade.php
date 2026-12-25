<script src="{{ asset('js/jquery1-3.4.1.min.js') }}"></script>
<script src="{{ asset('js/parsley.min.js') }}"></script>

<script src="{{ asset('js/popper.min.js') }}"></script>
<script src="{{ asset('js/bootstrap.min.js') }}"></script>
<script src="{{ asset('js/metisMenu.js') }}"></script>
<script src="{{ asset('js/custom.js') }}?v={{ @filemtime(public_path('js/custom.js')) }}"></script>
<script src="{{ asset('vendors/package/dist/sweetalert2.all.min.js') }}"></script>
<script src="{{ asset('js/staff/staff.js') }}?v={{ @filemtime(public_path('js/staff/staff.js')) }}"></script>

@vite(['resources/js/app.js'])
