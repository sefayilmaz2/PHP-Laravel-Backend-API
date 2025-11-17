<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TranslationSeeder extends Seeder
{
    public function run(): void
    {
        $translations = [
            // English translations
            ['language_id' => 1, 'key' => 'auth.login', 'value' => 'Login', 'group' => 'auth', 'created_at' => now(), 'updated_at' => now()],
            ['language_id' => 1, 'key' => 'auth.logout', 'value' => 'Logout', 'group' => 'auth', 'created_at' => now(), 'updated_at' => now()],
            ['language_id' => 1, 'key' => 'auth.forgot_password', 'value' => 'Forgot Password', 'group' => 'auth', 'created_at' => now(), 'updated_at' => now()],
            ['language_id' => 1, 'key' => 'auth.reset_password', 'value' => 'Reset Password', 'group' => 'auth', 'created_at' => now(), 'updated_at' => now()],
            ['language_id' => 1, 'key' => 'common.welcome', 'value' => 'Welcome', 'group' => 'common', 'created_at' => now(), 'updated_at' => now()],
            ['language_id' => 1, 'key' => 'common.success', 'value' => 'Success', 'group' => 'common', 'created_at' => now(), 'updated_at' => now()],
            ['language_id' => 1, 'key' => 'common.error', 'value' => 'Error', 'group' => 'common', 'created_at' => now(), 'updated_at' => now()],
            
            // Turkish translations
            ['language_id' => 2, 'key' => 'auth.login', 'value' => 'Giriş Yap', 'group' => 'auth', 'created_at' => now(), 'updated_at' => now()],
            ['language_id' => 2, 'key' => 'auth.logout', 'value' => 'Çıkış Yap', 'group' => 'auth', 'created_at' => now(), 'updated_at' => now()],
            ['language_id' => 2, 'key' => 'auth.forgot_password', 'value' => 'Şifremi Unuttum', 'group' => 'auth', 'created_at' => now(), 'updated_at' => now()],
            ['language_id' => 2, 'key' => 'auth.reset_password', 'value' => 'Şifre Sıfırla', 'group' => 'auth', 'created_at' => now(), 'updated_at' => now()],
            ['language_id' => 2, 'key' => 'common.welcome', 'value' => 'Hoş Geldiniz', 'group' => 'common', 'created_at' => now(), 'updated_at' => now()],
            ['language_id' => 2, 'key' => 'common.success', 'value' => 'Başarılı', 'group' => 'common', 'created_at' => now(), 'updated_at' => now()],
            ['language_id' => 2, 'key' => 'common.error', 'value' => 'Hata', 'group' => 'common', 'created_at' => now(), 'updated_at' => now()],
            
            // German translations
            ['language_id' => 3, 'key' => 'auth.login', 'value' => 'Anmelden', 'group' => 'auth', 'created_at' => now(), 'updated_at' => now()],
            ['language_id' => 3, 'key' => 'auth.logout', 'value' => 'Abmelden', 'group' => 'auth', 'created_at' => now(), 'updated_at' => now()],
            ['language_id' => 3, 'key' => 'auth.forgot_password', 'value' => 'Passwort vergessen', 'group' => 'auth', 'created_at' => now(), 'updated_at' => now()],
            ['language_id' => 3, 'key' => 'auth.reset_password', 'value' => 'Passwort zurücksetzen', 'group' => 'auth', 'created_at' => now(), 'updated_at' => now()],
            ['language_id' => 3, 'key' => 'common.welcome', 'value' => 'Willkommen', 'group' => 'common', 'created_at' => now(), 'updated_at' => now()],
            ['language_id' => 3, 'key' => 'common.success', 'value' => 'Erfolg', 'group' => 'common', 'created_at' => now(), 'updated_at' => now()],
            ['language_id' => 3, 'key' => 'common.error', 'value' => 'Fehler', 'group' => 'common', 'created_at' => now(), 'updated_at' => now()],
        ];

        DB::table('translations')->insert($translations);
    }
}

