<?php

namespace App\Actions\Fortify;

use App\Models\User;
use App\Mail\RegisterSuccessMail;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Laravel\Fortify\Contracts\CreatesNewUsers;
use Laravel\Jetstream\Jetstream;

class CreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules;

    public function create(array $input): User
    {
        Validator::make($input, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => $this->passwordRules(),
            'nomor_hp' => ['required', 'string', 'max:20'],
            'nik' => ['required', 'string', 'max:20'],
            'alamat' => ['required', 'string', 'max:255'],
            'terms' => Jetstream::hasTermsAndPrivacyPolicyFeature()
                ? ['accepted', 'required']
                : '',
        ])->validate();

        $user = User::create([
            'name' => $input['name'],
            'email' => $input['email'],
            'password' => Hash::make($input['password']),
            'nomor_hp' => $input['nomor_hp'],
            'nik' => $input['nik'],
            'alamat' => $input['alamat'],
        ]);

       Mail::to($user->email)
    ->queue(
        (new RegisterSuccessMail($user))->onQueue('default')
    );
        return $user;
    }
}
