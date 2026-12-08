<?php

namespace App\Actions\Fortify;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Laravel\Fortify\Contracts\CreatesNewUsers;
use Illuminate\Validation\Rules\Password;

class CreateNewUser implements CreatesNewUsers
{
    public function create(array $input): User
    {
        // Validasi data registrasi mahasiswa
        $validated = Validator::make($input, [
            'name' => ['required', 'string', 'max:255'],

            'nomor_induk' => [
                'required',
                'string',
                'max:50',
                'unique:users,nomor_induk',
            ],

            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                'unique:users,email',
            ],

            'password' => [
                'required',
                'string',
                'confirmed',
                Password::min(8),
            ],
        ])->validate();

        // Role ditentukan langsung oleh server.
        // Pengguna tidak bisa memilih atau mengubah role.
        return User::create([
            'name' => $validated['name'],
            'nomor_induk' => $validated['nomor_induk'],
            'email' => $validated['email'],
            'role' => 'mahasiswa',
            'password' => Hash::make($validated['password']),
        ]);
    }
}