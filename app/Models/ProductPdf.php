<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductPdf extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'pdf_heading',
        'pdf_file',
    ];
}
