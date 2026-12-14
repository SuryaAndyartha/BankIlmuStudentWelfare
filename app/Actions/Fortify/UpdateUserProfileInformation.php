<?php

namespace App\Actions\Fortify;

use App\Models\User;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Laravel\Fortify\Contracts\UpdatesUserProfileInformation;

class UpdateUserProfileInformation implements UpdatesUserProfileInformation
{
    /**
     * Hanya nama yang bisa diubah. Email terikat ke NRP, jadi tidak bisa diganti sendiri.
     *
     * @param  array<string, string>  $input
     *
     * @throws ValidationException
     */
    public function update(User $user, array $input): void
    {
        Validator::make($input, [
            'name' => ['required', 'string', 'min:3', 'max:255'],
        ], [], ['name' => 'nama lengkap'])->validateWithBag('updateProfileInformation');

        $user->forceFill(['name' => trim($input['name'])])->save();
    }
}
