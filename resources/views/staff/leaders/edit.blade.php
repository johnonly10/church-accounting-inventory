@extends('layouts.leader')

@section('content')
    <div class="container-fluid p-0">
        <x-staff.form-page title="Edit Leader" home="Leaders" :home-route="route('leader.leaders.index')"
            :action="route('leader.leaders.update', $leader->id)" method="PUT" submit="Save leader">
            <x-staff.field name="name" label="Full name" :value="$leader->name" required />
            <x-staff.field name="nickname" label="Nickname" :value="$leader->nickname" required />
            <x-staff.field name="cell_name" label="Cell name" :value="$leader->cell_name" required />
        </x-staff.form-page>

        <x-sweet-alert entity="Leader" />
    </div>
@endsection
