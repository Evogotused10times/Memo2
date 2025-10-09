<?php

namespace Database\Seeders;

use App\Models\Section;
use Illuminate\Database\Seeder;

class SectionSeeder extends Seeder
{
    public function run(): void
    {
        $codes = ['A','B','C','D']; // adjust for Bethany sections
        foreach ($codes as $code) {
            Section::firstOrCreate(
                ['code' => $code],
                ['name' => "Section {$code}"]
            );
        }
    }
}
