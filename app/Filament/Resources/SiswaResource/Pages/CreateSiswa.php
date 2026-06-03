<?php

namespace App\Filament\Resources\SiswaResource\Pages;

use App\Filament\Resources\SiswaResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use App\Models\Siswa;

class CreateSiswa extends CreateRecord
{
    protected static string $resource = SiswaResource::class;
    protected function handleRecordCreation(array $data): Model
    {
        $user = User::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => Hash::make($data['password']),
            'role'     => 'siswa',
        ]);

        return Siswa::create([
            'user_id' => $user->id,
            'nis'     => $data['nis'],
            'kelas'   => $data['kelas'],
        ]);
    }
}
