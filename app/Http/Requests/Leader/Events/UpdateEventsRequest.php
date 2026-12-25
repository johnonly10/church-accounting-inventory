<?php

namespace App\Http\Requests\Leader\Events;

use Illuminate\Foundation\Http\FormRequest;

class UpdateEventsRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name'              => 'required|string|max:255',
            'short_description' => 'required|string|max:255',
            'description'       => 'required|string|max:1000',
            'start_at'          => 'required|date',
            'ends_at'           => 'required|date|after:start_at',
            'location'          => 'required|string|max:255',
            // An event needs a picture, so a removed one must be replaced.
            'image_path'        => 'nullable|required_if:remove_image,1|image|mimes:png,jpg,jpeg,gif|max:2048',
            'remove_image'      => 'nullable|in:0,1',
        ];
    }

    public function messages(): array
    {
        return [
            'image_path.required_if' => 'Choose a new image to replace the one you removed.',
        ];
    }
}
