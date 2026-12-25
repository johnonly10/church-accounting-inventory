{{--
    A built stylesheet written into the page, so a phone can draw the page without waiting for a second file.
    Only for small stylesheets the page needs at once. While "npm run dev" runs, it is a normal link.
--}}
@props(['file'])

@if (Vite::isRunningHot())
    @vite($file)
@else
    <style>{!! Vite::content($file) !!}</style>
@endif
