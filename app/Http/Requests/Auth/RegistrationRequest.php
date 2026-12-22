<?php

namespace App\Http\Requests\Auth;

use App\Support\PhoneNumber;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules;

class RegistrationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Normalize phone numbers before validation so uniqueness checks use one format.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'phone' => PhoneNumber::normalize($this->input('phone')),
            'preferred_language' => $this->input('preferred_language', config('app.locale')),
        ]);
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique('users', 'email')],
            'phone' => [
                'required',
                'string',
                function (string $attribute, mixed $value, callable $fail): void {
                    if (! is_string($value) || PhoneNumber::normalize($value) === null) {
                        $fail(__('validation.phone'));
                    }
                },
                Rule::unique('users', 'phone'),
            ],
            'preferred_language' => ['required', 'string', Rule::in(array_keys(config('app.supported_locales')))],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ];
    }
}
