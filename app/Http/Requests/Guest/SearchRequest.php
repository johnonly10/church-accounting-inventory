<?php

namespace App\Http\Requests\Guest;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;

class SearchRequest extends FormRequest
{
    /**
     * A search never fails on what was typed: long text is cut and anything that is not text is ignored.
     */
    protected function prepareForValidation(): void
    {
        $query = $this->query('q');

        $this->merge(['q' => is_string($query) ? Str::substr(Str::squish(mb_scrub($query)), 0, 100) : '']);
    }

    public function rules(): array
    {
        return ['q' => 'nullable|string|max:100'];
    }

    public function term(): string
    {
        return (string) $this->input('q');
    }
}
