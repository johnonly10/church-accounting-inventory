<div class="staff-stats">
    @foreach ($health as $name => $check)
        <div class="staff-stat">
            <span>{{ $name }}</span>
            <strong class="it-health">{{ $check['text'] }}</strong>
            <span @class(['staff-tag mt-2', 'staff-tag--good' => $check['ok'] === true, 'staff-tag--danger' => $check['ok'] === false])>{{ match ($check['ok']) { true => 'OK', false => 'Needs a look', default => 'Unknown' } }}</span>
        </div>
    @endforeach
</div>
