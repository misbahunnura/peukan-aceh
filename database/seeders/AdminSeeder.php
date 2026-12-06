<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    /**
     * Membuat akun admin. Aman dijalankan berulang kali:
     * kalau emailnya sudah ada, kata sandinya TIDAK ditimpa.
     *
     * Email dan kata sandi bisa diatur lewat .env:
     *   ADMIN_EMAIL=admin@peukan.test
     *   ADMIN_PASSWORD=ganti-dengan-sandi-kuat
     */
    public function run(): void
    {
        $email = env('ADMIN_EMAIL', 'admin@peukan.test');
        $password = env('ADMIN_PASSWORD', 'admin12345');

        $user = User::firstOrNew(['email' => $email]);

        if (! $user->exists) {
            $user->name = 'Admin Peukan';
            $user->password = $password; // di-hash otomatis oleh cast 'hashed'
        }

        $user->is_admin = true;
        $user->save();
    }
}
