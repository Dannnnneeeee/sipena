<?php

namespace App\Filament\Resources\GuruResource\Pages;

use App\Filament\Resources\GuruResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use App\Models\Guru;
class CreateGuru extends CreateRecord
{
    protected static string $resource = GuruResource::class;
    protected function handleRecordCreation(array $data): Model
    {
        $user = User::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => Hash::make($data['password']),
            'role'     => 'guru',
        ]);

        return Guru::create([
            'user_id'        => $user->id,
            'kode_guru'      => $data['kode_guru'],
            'mata_pelajaran' => $data['mata_pelajaran'],
        ]);
    }
}
