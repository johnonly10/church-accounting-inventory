{{-- Puts a small stylesheet in the page, so phones show it faster --}}
@props(['file'])

@if (Vite::isRunningHot())
    @vite($file)
@else
    <style>{!! Vite::content($file) !!}</style>
@endif
