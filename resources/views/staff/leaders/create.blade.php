@extends('layouts.leader')

@section('content')
    <div class="container-fluid p-0">
        <x-staff.form-page title="Add Leader" home="Leaders" :home-route="route('leader.leaders.index')"
            :action="route('leader.leaders.store')" submit="Save leader">
            <x-staff.field name="name" label="Full name" required />
            <x-staff.field name="nickname" label="Nickname" required />
            <x-staff.field name="cell_name" label="Cell name" required />
        </x-staff.form-page>

        <x-sweet-alert entity="Leader" />
    </div>
@endsection
