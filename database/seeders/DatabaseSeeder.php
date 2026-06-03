<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Guru;
use App\Models\Siswa;
use App\Models\Nilai;
use App\Support\NilaiHelper;
class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
       // 1 admin
       User::create([
        'name' => 'Administrator',
        'email' => 'admin@sekolah.test',
        'password' => Hash::make('password'),
        'role' => 'admin',
    ]);

    // 3 guru (satu per mapel)
    $mapel = [
        ['Budi Santoso', 'budi@sekolah.test', 'G001', 'Matematika'],
        ['Siti Aminah',  'siti@sekolah.test', 'G002', 'IPA'],
        ['Andi Wijaya',  'andi@sekolah.test', 'G003', 'Bahasa Indonesia'],
    ];
    $gurus = [];
    foreach ($mapel as [$nama, $email, $kode, $mp]) {
        $u = User::create([
            'name' => $nama, 'email' => $email,
            'password' => Hash::make('password'), 'role' => 'guru',
        ]);
        $gurus[] = Guru::create([
            'user_id' => $u->id, 'kode_guru' => $kode, 'mata_pelajaran' => $mp,
        ]);
    }

    // 3 siswa
    $dataSiswa = [
        ['Ahmad Fauzi',  'ahmad@sekolah.test', '1001', '6A'],
        ['Dewi Lestari', 'dewi@sekolah.test',  '1002', '6A'],
        ['Rudi Hartono', 'rudi@sekolah.test',  '1003', '6B'],
    ];
    $siswas = [];
    foreach ($dataSiswa as [$nama, $email, $nis, $kelas]) {
        $u = User::create([
            'name' => $nama, 'email' => $email,
            'password' => Hash::make('password'), 'role' => 'siswa',
        ]);
        $siswas[] = Siswa::create([
            'user_id' => $u->id, 'nis' => $nis, 'kelas' => $kelas,
        ]);
    }

    // Nilai: tiap siswa dinilai oleh tiap guru (nilai_akhir & status terisi otomatis)
    $contohNilai = [
        [85, 78, 90], [70, 65, 80], [60, 55, 68],
    ];
    foreach ($siswas as $i => $siswa) {
        foreach ($gurus as $j => $guru) {
            [$t, $uts, $uas] = $contohNilai[($i + $j) % 3];
            $akhir = NilaiHelper::hitungNilaiAkhir($t, $uts, $uas);
            Nilai::create([
                'siswa_id'    => $siswa->id,
                'guru_id'     => $guru->id,
                'nilai_tugas' => $t,
                'nilai_uts'   => $uts,
                'nilai_uas'   => $uas,
                'nilai_akhir' => $akhir,
                'status'      => NilaiHelper::tentukanKelulusan($akhir),
            ]);
        }
    }
    }
}
