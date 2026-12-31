<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Demo accounts have passwords published in the README.
        if (app()->environment('local', 'testing')) {
            $this->call(UserAndPartnerSeeder::class);
        }

        $this->call([
            TestPackageAndQuestionSeeder::class,
            FaqSeeder::class,
        ]);
    }
}
