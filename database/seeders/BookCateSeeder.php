<?php

namespace Database\Seeders;

use App\Models\BookCate;
use Illuminate\Database\Seeder;

class BookCateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    { {
            $cats = ['Fiction', 'Science', 'History', 'Technology', 'Literature'];

            foreach ($cats as $c) {
                BookCate::create(['name' => $c, 'created_at' => now(), 'updated_at' => now()]);
            }
        }
    }
}
