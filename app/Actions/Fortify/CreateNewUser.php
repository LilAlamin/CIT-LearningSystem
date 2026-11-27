<?php

namespace App\Actions\Fortify;

use App\Concerns\PasswordValidationRules;
use App\Concerns\ProfileValidationRules;
use App\Models\User;
use Illuminate\Support\Facades\Validator;
use Laravel\Fortify\Contracts\CreatesNewUsers;

class CreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules, ProfileValidationRules;

    /**
     * Validate and create a newly registered user.
     *
     * @param  array<string, string>  $input
     */
    public function create(array $input): User
    {
        Validator::make($input, [
            ...$this->profileRules(),
            'email' => [
                ...$this->emailRules(),
                function (string $attribute, mixed $value, \Closure $fail): void {
                    $domain = strtolower(substr(strrchr((string) $value, '@') ?: '', 1));
                    $blockedDomains = [
                        'euploading.com',
                        'mailinator.com',
                        'tempmail.com',
                        'guerrillamail.com',
                        '10minutemail.com',
                        'yopmail.com',
                        'trashmail.com',
                        'sharklasers.com',
                        'getnada.com',
                        'dispostable.com',
                    ];

                    if (in_array($domain, $blockedDomains, true)) {
                        $fail('Domain email sementara tidak diperbolehkan untuk pendaftaran.');
                    }
                },
            ],
            'password' => $this->passwordRules(),
            'role' => ['prohibited'],
            'email_verified_at' => ['prohibited'],
        ])->validate();

        return User::create([
            'name' => $input['name'],
            'email' => $input['email'],
            'major' => $input['major'],
            'batch_year' => $input['batch_year'],
            'password' => $input['password'],
        ]);
    }
}
