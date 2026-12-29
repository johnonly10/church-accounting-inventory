{{-- Asks first when an .archive, .restore or .force-delete button is pressed, see resources/js/alerts/kit.js --}}
@props(['entity' => 'record'])

<span data-record-buttons="{{ $entity }}" hidden></span>
