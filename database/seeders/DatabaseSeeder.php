<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use App\Models\Province;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $kadis = User::create([
            'name' => 'Arumbiwimbi',
            'email' => 'arumbiwimbiTATI@yopmail.com',
            'password' => bcrypt('password123'),
            'position' => 'Kepala Dinas',
            'supervisor_id' => null,
        ]);

        $kabid1 = User::create([
            'name' => 'Beatrice',
            'email' => 'beatriceTATI@yopmail.com',
            'password' => bcrypt('password123'),
            'position' => 'Kepala Bidang 1',
            'supervisor_id' => $kadis->id,
        ]);
        $kabid2 = User::create([
            'name' => 'Christopher',
            'email' => 'christopherTATI@yopmail.com',
            'password' => bcrypt('password123'),
            'position' => 'Kepala Bidang 2',
            'supervisor_id' => $kadis->id,
        ]);

        User::create([
            'name' => 'Bryan',
            'email' => 'bryanTATI@yopmail.com',
            'password' => bcrypt('password123'),
            'position' => 'Staff Bidang 1',
            'supervisor_id' => $kabid1->id,
        ]);
        User::create([
            'name' => 'Christina',
            'email' => 'christinaTATI@yopmail.com',
            'password' => bcrypt('password123'),
            'position' => 'Staff Bidang 2',
            'supervisor_id' => $kabid2->id,
        ]);
        
        // User::factory(10)->create();

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        // Provinces
        $json = File::get(database_path('data/provinces.json'));
        $data = json_decode($json, true);
        $provinces = $data['data'] ?? $data; 

        foreach ($provinces as $province) {
            Province::updateOrCreate(
                ['id' => $province['code']],
                ['name' => $province['name']]
            );
        }
    }
}
