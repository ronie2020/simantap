<?php

namespace App\Http\Requests;

use App\Models\User;
use App\Services\PoinCalculator;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProfileUpdateRequest extends FormRequest
{
    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'nama_lengkap' => ['required', 'string', 'max:255'],
            'email' => [
                'nullable',
                'string',
                'lowercase',
                'email',
                'max:255',
                Rule::unique(User::class)->ignore($this->user()->id),
            ],
            'kelas' => ['nullable', 'string', 'max:10'],
            'bidang_minat' => ['nullable', Rule::in(array_merge(PoinCalculator::BIDANG_LIST, ['Sains', 'Seni', 'Olahraga', 'Lainnya']))],
        ];
    }
}
