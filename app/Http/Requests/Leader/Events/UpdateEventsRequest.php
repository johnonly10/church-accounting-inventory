<?php

namespace App\Http\Requests\Leader\Events;

class UpdateEventsRequest extends StoreEventsRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            // An event needs a picture, so a removed one must be replaced.
            'image_path'        => 'nullable|required_if:remove_image,1|image|mimes:png,jpg,jpeg,gif|max:2048',
            'remove_image'      => 'nullable|in:0,1',
        ] + parent::rules();
    }

    public function messages(): array
    {
        return [
            'image_path.required_if' => 'Choose a new image to replace the one you removed.',
        ] + parent::messages();
    }
}
