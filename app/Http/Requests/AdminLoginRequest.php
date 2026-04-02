<?php

namespace App\Http\Requests;

use App\Models\GoogleReCaptcha;
use App\Models\User;
use App\Rules\CaptchaValidate;
use App\Rules\EmailRule;
use Illuminate\Foundation\Http\FormRequest;

class AdminLoginRequest extends FormRequest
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
        // $reCaptcha = GoogleReCaptcha::first();
        $reCaptcha = null;

        $rules = [
            'email' => ['required', 'email'],
            'password' => 'required',
        ];

        if ($reCaptcha && $reCaptcha->is_active) {

            $user = User::where('email', $this->email)->first();
            $isAdmin = ($user && $user->hasRole('root')) ? true : false;

            if (!$isAdmin) {
                $rules['g-recaptcha-response'] = ['required', new CaptchaValidate];
            }
        }

        $rules['captcha'] = [
            'required',
            function ($attribute, $value, $fail) {
                if (!session()->has('captcha_code')) {
                    $fail('CAPTCHA session expired. Please refresh.');
                    return;
                }
                if (session('captcha_code') !== strtoupper($value)) {
                    $fail('The CAPTCHA code is incorrect.');
                } else {
                    session()->forget('captcha_code');
                }
            }
        ];

        return $rules;
    }

    /**
     * Get the error messages for the defined validation rules.
     */
    public function messages(): array
    {
        return [
            'g-recaptcha-response.required' => 'The captcha field is required.',
        ];
    }
}
