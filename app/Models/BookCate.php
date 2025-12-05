<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BookCate extends Model
{
    protected $table = 'book_cates';
    protected $fillable = ['name'];

    public function books()
    {
        return $this->hasMany(Book::class, 'book_category_id');
    }
}
