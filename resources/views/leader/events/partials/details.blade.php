{{-- What members need to know before they join. Everything here is optional. Needs $event, null for a new one. --}}
@php
    $fields = [
        // name => [label, input type, placeholder, hint, other attributes]
        'audience' => ['Who Can Join', 'text', 'Example: Youth, ages 13 to 25', null, ['maxlength' => 255]],
        'speaker' => ['Speaker or Host', 'text', 'Enter the name of the speaker or host', null, ['maxlength' => 255]],
        'program' => ['Program', 'textarea', "2:00 PM Registration\n2:30 PM Worship\n3:00 PM Message", 'Put each part on its own line.', ['maxlength' => 5000]],
        'reminders' => ['What to Bring and Reminders', 'textarea', "Bring your Bible and a notebook\nWear comfortable clothes", 'Put each reminder on its own line.', ['maxlength' => 5000]],
        'fee' => ['Fee in Pesos', 'number', '0.00', 'Leave empty if the event is free.', ['min' => 0, 'max' => 999999.99, 'step' => '0.01']],
        'capacity' => ['Number of Places', 'number', 'Example: 100', 'Leave empty if there is no limit.', ['min' => 1, 'max' => 100000, 'step' => 1]],
        'join_until' => ['Last Day to Join', 'datetime-local', '', 'Leave empty to let members join until the event ends.', []],
        'contact_person' => ['Contact Person', 'text', 'Who can members ask about this event?', 'Everyone who opens the event page can see this.', ['maxlength' => 255]],
        'contact_number' => ['Contact Number', 'text', 'Example: 0917 123 4567', 'Everyone who opens the event page can see this.', ['maxlength' => 50]],
    ];
@endphp

<div class="mb-4">
    <h5 class="mb-3 text-primary">
        <i class="fas fa-circle-info me-2"></i>
        Details for Members
    </h5>
    <div class="row g-3">
        @foreach ($fields as $name => [$label, $type, $placeholder, $hint, $attributes])
            @php
                $saved = $event?->{$name};
                $value = old($name, $saved instanceof \DateTimeInterface ? $saved->format('Y-m-d\TH:i') : $saved);
            @endphp
            <div class="col-md-6">
                <label class="form-label fw-semibold" for="{{ $name }}">{{ $label }}</label>
                @if ($type === 'textarea')
                    <textarea class="form-control @error($name) is-invalid @enderror" id="{{ $name }}" name="{{ $name }}"
                        rows="5" placeholder="{{ $placeholder }}" maxlength="{{ $attributes['maxlength'] }}">{{ $value }}</textarea>
                @else
                    <input type="{{ $type }}" class="form-control @error($name) is-invalid @enderror"
                        id="{{ $name }}" name="{{ $name }}" placeholder="{{ $placeholder }}"
                        value="{{ $value }}"
                        @foreach ($attributes as $key => $setting) {{ $key }}="{{ $setting }}" @endforeach>
                @endif
                @error($name)
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                @if ($hint)
                    <small class="text-muted d-block mt-1">{{ $hint }}</small>
                @endif
            </div>
        @endforeach
    </div>
</div>
