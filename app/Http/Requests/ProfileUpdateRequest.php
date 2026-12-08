<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProfileUpdateRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $emailRules = [
            'required',
            'string',
            'lowercase',
            'email',
            'max:255',
            Rule::unique(User::class)->ignore($this->user()->id),
        ];

        // Jika pengguna memiliki data anggota,
        // email juga harus unik di tabel members.
        $member = $this->user()->member;

        if ($member) {
            $emailRules[] = Rule::unique('members', 'email')
                ->ignore($member->id);
        }

        return [
            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'email' => $emailRules,

            'phone' => [
                'nullable',
                'string',
                'max:20',
            ],

            'address' => [
                'nullable',
                'string',
                'max:500',
            ],
        ];
    }
}
