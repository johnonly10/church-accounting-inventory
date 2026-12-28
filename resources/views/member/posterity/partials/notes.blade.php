{{-- The result of the last action. --}}
@if (session('success'))
    <div class="pp-note pp-note--green" role="status">{{ session('success') }}</div>
@endif
@if (session('error'))
    <div class="pp-note pp-note--amber" role="alert">{{ session('error') }}</div>
@endif
