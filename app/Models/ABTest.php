<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ABTest extends Model
{
    use HasFactory;

    protected $table = 'ab_tests';

    protected $fillable = [
        'key',
        'variant_a',
        'variant_b',
        'is_generating',
        'views_A',
        'views_B',
        'conversions_A',
        'conversions_B',
        'status'
    ];
}
