<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('books')->insert(
            [
                ['title' => 'The Silent Forest', 'author' => 'Arthur Adams', 'price' => 1250.50, 'stock' => 10, 'book_category_id' => 1, 'created_at' => now(), 'updated_at' => now()],
                ['title' => 'Science of Everything', 'author' => 'Dr. Karen Wells', 'price' => 1750.00, 'stock' => 8, 'book_category_id' => 2, 'created_at' => now(), 'updated_at' => now()],
                ['title' => 'Ancient Wars', 'author' => 'Mark Grimshaw', 'price' => 1490.75, 'stock' => 5, 'book_category_id' => 3, 'created_at' => now(), 'updated_at' => now()],
                ['title' => 'Modern Tech Guide', 'author' => 'Linda Howard', 'price' => 2100.00, 'stock' => 12, 'book_category_id' => 4, 'created_at' => now(), 'updated_at' => now()],
                ['title' => 'Classic Poems', 'author' => 'Emily Rhodes', 'price' => 990.00, 'stock' => 6, 'book_category_id' => 5, 'created_at' => now(), 'updated_at' => now()],

                ['title' => 'Journey Beyond', 'author' => 'Peter Clarke', 'price' => 1350.20, 'stock' => 9, 'book_category_id' => 1, 'created_at' => now(), 'updated_at' => now()],
                ['title' => 'Physics Simplified', 'author' => 'Dr. Alan Brent', 'price' => 1890.80, 'stock' => 7, 'book_category_id' => 2, 'created_at' => now(), 'updated_at' => now()],
                ['title' => 'World Empires', 'author' => 'Samantha Green', 'price' => 1600.00, 'stock' => 4, 'book_category_id' => 3, 'created_at' => now(), 'updated_at' => now()],
                ['title' => 'AI Revolution', 'author' => 'Chris Lowe', 'price' => 2450.99, 'stock' => 15, 'book_category_id' => 4, 'created_at' => now(), 'updated_at' => now()],
                ['title' => 'The Storyteller', 'author' => 'Helen Brooks', 'price' => 1100.50, 'stock' => 11, 'book_category_id' => 5, 'created_at' => now(), 'updated_at' => now()],

                ['title' => 'Lost Kingdom', 'author' => 'Daniel Price', 'price' => 1450.00, 'stock' => 10, 'book_category_id' => 1, 'created_at' => now(), 'updated_at' => now()],
                ['title' => 'Chemistry Lab Book', 'author' => 'Dr. Maria Felix', 'price' => 1700.00, 'stock' => 8, 'book_category_id' => 2, 'created_at' => now(), 'updated_at' => now()],
                ['title' => 'Historical Legends', 'author' => 'George Miller', 'price' => 1520.10, 'stock' => 5, 'book_category_id' => 3, 'created_at' => now(), 'updated_at' => now()],
                ['title' => 'Programming Basics', 'author' => 'John Russell', 'price' => 2000.00, 'stock' => 13, 'book_category_id' => 4, 'created_at' => now(), 'updated_at' => now()],
                ['title' => 'World Literature', 'author' => 'Sandra Lewis', 'price' => 980.00, 'stock' => 7, 'book_category_id' => 5, 'created_at' => now(), 'updated_at' => now()],

                ['title' => 'Moonlight Tales', 'author' => 'Kevin Ward', 'price' => 1300.40, 'stock' => 9, 'book_category_id' => 1, 'created_at' => now(), 'updated_at' => now()],
                ['title' => 'Biology for Beginners', 'author' => 'Dr. Sarah Lyons', 'price' => 1650.60, 'stock' => 6, 'book_category_id' => 2, 'created_at' => now(), 'updated_at' => now()],
                ['title' => 'Kings & Queens', 'author' => 'Richard Scott', 'price' => 1580.50, 'stock' => 5, 'book_category_id' => 3, 'created_at' => now(), 'updated_at' => now()],
                ['title' => 'Digital Age', 'author' => 'Michael Cook', 'price' => 2250.00, 'stock' => 10, 'book_category_id' => 4, 'created_at' => now(), 'updated_at' => now()],
                ['title' => 'Golden Verses', 'author' => 'Laura Hill', 'price' => 1050.90, 'stock' => 6, 'book_category_id' => 5, 'created_at' => now(), 'updated_at' => now()],
            ]
        );
    }
}
