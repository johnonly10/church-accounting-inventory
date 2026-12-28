{{-- A fact from config/privacy.php, or a clearly marked empty place while the church has not given it --}}
@props(['what', 'value' => null])
@if (filled($value)){{ $value }}@else<mark class="legal-confirm">[To be confirmed by the church: {{ $what }}]</mark>@endif
