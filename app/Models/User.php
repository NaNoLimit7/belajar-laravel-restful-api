<?php

namespace App\Models;

use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Override;

class User extends Model implements Authenticatable
{
    protected $table = "users";
    protected $primaryKey = "id";
    protected $keyType = "int";
    public $timestamps = true;
    public $incrementing = true;

    protected $fillable = ['username', 'password', 'name'];

    public function contacts(): HasMany
    {
        return $this->hasMany(Contact::class, "user_id", "id");
    }

    #[Override]
    public function getAuthIdentifierName()
    {
        return 'username'; // mengembalikan kolom username untuk dicocokkan dengan id (username) yang tersimpan di session server
    }

    #[Override]
    public function getAuthIdentifier()
    {
        return $this->username; // mengembalikan isi kolom username untuk dimasukkan ke session server
    }

    #[Override]
    public function getAuthPasswordName()
    {
        return 'password';
    }

    #[Override]
    public function getAuthPassword()
    {
        return $this->password; // mengembalikan nilai password
    }

    #[Override]
    public function getRememberToken()
    {
        return $this->token;
    }

    #[Override]
    public function setRememberToken($value)
    {
        $this->token = $value;
    }

    #[Override]
    public function getRememberTokenName()
    {
        return 'token';
    }
}
