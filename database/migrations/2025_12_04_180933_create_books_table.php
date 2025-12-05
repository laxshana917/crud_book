<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBooksTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    /*id (primary key, auto-increment)

        title (string)

        author (string)

        price (decimal)

        stock (integer)

        created_at (timestamp)

        updated_at (timestamp)

        book_category_id(foreign) */
    public function up()
    {
        Schema::create('books', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('author');
            $table->decimal('price', 8, 2);
            $table->integer('stock')->default(0);

            // Correct foreign key
            $table->foreignId('book_category_id')
                ->nullable()
                ->constrained('book_cates')
                ->onDelete('cascade');

            $table->timestamps();
        });
    }



    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('books');
    }
}
