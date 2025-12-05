<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBookCatesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */

    /*id (primary key, auto-increment)

        name (string)

        created_at (timestamp)

        updated_at (timestamp)*/


    public function up()
    {
        Schema::create('book_cates', function (Blueprint $table) {
            $table->id();
            $table->string('name');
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
        Schema::dropIfExists('book_cates');
    }
}
