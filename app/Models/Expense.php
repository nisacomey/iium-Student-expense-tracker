<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Expense extends Model
{
    protected $fillable = [
        'user_id',
        'expense_name',
        'amount',
        'category_id',
        'expense_date',
        'description',
    ];

    // Each expense belongs to one user
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Each expense belongs to one category
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}