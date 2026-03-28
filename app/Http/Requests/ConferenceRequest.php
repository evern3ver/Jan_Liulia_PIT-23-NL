<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ConferenceRequest extends FormRequest
{

    public function authorize(): bool
    {
        return true;
    }


    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'lecturers' => 'required|string|max:500',
            'date' => 'required|date',
            'time' => 'required',
            'address' => 'required|string|max:255',
            'max_participants' => 'required|integer|min:1',
        ];
    }


    public function messages(): array
    {
        return [
            'title.required' => __('validation.custom.title.required'),
            'description.required' => __('validation.custom.description.required'),
            'lecturers.required' => __('validation.custom.lecturers.required'),
            'date.required' => __('validation.custom.date.required'),
            'time.required' => __('validation.custom.time.required'),
            'address.required' => __('validation.custom.address.required'),
            'max_participants.required' => __('validation.custom.max_participants.required'),
        ];
    }
}
