<?php

namespace App\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PortfolioDemoSeeder extends Seeder
{
    public function run(): void
    {
        $allowed = app()->environment('testing') ? ':memory:' : database_path('p5_demo.sqlite');
        if (!app()->environment('local', 'testing') || DB::getDriverName() !== 'sqlite' || DB::getDatabaseName() !== $allowed) {
            throw new \RuntimeException('Only the isolated portfolio SQLite database is allowed.');
        }
        DB::transaction(function (): void {
            foreach (['Belajar Vue', 'Coba pencarian', 'Ubah tugas ini'] as $content) {
                DB::table('todolists')->updateOrInsert(['content' => $content], ['created_at' => now(), 'updated_at' => now()]);
            }
        });
    }
}
