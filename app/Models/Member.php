<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['member_code', 'name', 'email', 'phone', 'address'])]
class Member extends Model
{
    public function borrowings(): HasMany
    {
        return $this->hasMany(Borrowing::class);
    }
}
