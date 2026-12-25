@extends('layouts.staff')

@section('content')
    <div class="container-fluid p-0">
        <x-staff.form-page title="Edit Signature" home="Signatures" :home-route="route('staff.signatures.index')"
            :action="route('staff.signatures.update', $signature->id)" method="PUT" submit="Save signature">
            <x-staff.field name="name" label="Name" :value="$signature->name" required />
            <x-staff.field name="label" label="Label" :value="$signature->label" placeholder="Prepared by" required />
            <x-staff.field name="position_id" label="Position" :value="$signature->position_id" :options="$positions->pluck('name', 'id')" placeholder="Select a position" required />
            <div class="staff-field staff-field--wide">
                <input type="hidden" name="is_active" value="0">
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" role="switch" id="is_active" name="is_active"
                        value="1" @checked(old('is_active', $signature->is_active))>
                    <label class="form-check-label" for="is_active">Print this signature on the PDF reports</label>
                </div>
            </div>
        </x-staff.form-page>

        <x-sweet-alert entity="Signature" />
    </div>
@endsection
