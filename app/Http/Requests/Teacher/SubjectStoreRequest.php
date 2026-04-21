<?php

namespace App\Http\Requests\Teacher;

use Illuminate\Foundation\Http\FormRequest;

class SubjectStoreRequest extends FormRequest
{
    /**
     * ගුරුවරයාට (teacher) විෂයක් නිර්මාණය කිරීමට අවසර තිබේදැයි පරීක්ෂා කිරීම.
     */
    public function authorize(): bool
    {
        // මෙම Route එක teacher middleware එක යටතේ ඇති නිසා,
        // සත්‍යාපිත teacher කෙනෙකුට සෑම විටම අවසර ඇත.
        return $this->user() && $this->user()->role === 'teacher';
    }

    /**
     * Store මෙහෙයුම සඳහා අවශ්‍ය Validation Rules.
     */
    public function rules(): array
    {
        return [
            // විෂය නම අවශ්‍යයි, string විය යුතුයි, උපරිම අකුරු 255.
            'name' => ['required', 'string', 'max:255'],
            // පන්තියේ නම අවශ්‍යයි, string විය යුතුයි, උපරිම අකුරු 255.
            'class_name' => ['required', 'string', 'max:255'],
        ];
    }
}
