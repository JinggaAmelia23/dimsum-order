<?php

namespace Database\Seeders;

use App\Models\Menu;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        $menus = [
            ['name' => 'Dimsum Ayam',      'price' => 15000, 'stock' => 50, 'description' => 'Siomay ayam kukus dengan isian daging ayam cincang.'],
            ['name' => 'Dimsum Mentai',    'price' => 20000, 'stock' => 40, 'description' => 'Dimsum ayam dengan saus mentai yang dibakar.'],
            ['name' => 'Dimsum Udang',     'price' => 18000, 'stock' => 40, 'description' => 'Dimsum isi udang dengan kulit tipis.'],
            ['name' => 'Dimsum Mozarella', 'price' => 20000, 'stock' => 30, 'description' => 'Dimsum ayam dengan lelehan keju mozarella.'],
        ];

        foreach ($menus as $menu) {
            // firstOrCreate: hanya membuat menu yang belum ada, sehingga seeder
            // aman dijalankan ulang dan tidak menimpa stok yang sudah berkurang
            Menu::firstOrCreate(['name' => $menu['name']], $menu);
        }
    }
}
