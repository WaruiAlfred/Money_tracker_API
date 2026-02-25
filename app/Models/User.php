<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     * No password or auth fields – authentication is not required.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
    ];

    // ---------------------------------------------------------------
    // Relationships
    // ---------------------------------------------------------------

    /**
     * A user can own many wallets.
     */
    public function wallets(): HasMany
    {
        return $this->hasMany(Wallet::class);
    }
}
