<?php

namespace App\Http\Requests\Teacher;

use Illuminate\Foundation\Http\FormRequest;

class SubjectUpdateRequest extends FormRequest
{
    /**
     * ගුරුවරයාට (teacher) විෂයක් යාවත්කාලීන කිරීමට අවසර තිබේදැයි පරීක්ෂා කිරීම.
     */
    public function authorize(): bool
    {
        // මෙම Route එක teacher middleware එක යටතේ ඇති නිසා,
        // සත්‍යාපිත teacher කෙනෙකුට සෑම විටම අවසර ඇත.
        // එසේම, ගුරුවරයාට අයිති විෂයයක් පමණක් වෙනස් කිරීමට අවසර දිය යුතුය.
        $subject = $this->route('subject'); // URL එකෙන් Subject Model එක ලබා ගැනීම
        return $this->user() && $this->user()->role === 'teacher' && $this->user()->id === $subject->teacher_id;
    }

    /**
     * Update මෙහෙයුම සඳහා අවශ්‍ය Validation Rules.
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
