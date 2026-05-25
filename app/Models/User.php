<?php
namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;
    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'photo',
        'language',
        'is_admin',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function ticketPurchases(){
        return $this ->hasMany (TicketPurchases::class);
    }

     public function getInitialsAttribute(): string {
        $words = explode(' ', $this->name);
        $initials = '';
        foreach (array_slice($words, 0, 2) as $word) {
            $initials .= strtoupper($word[0]);
        }
        return $initials;
    }

    public function getPhotoUrlAttribute(): string {
        return $this->photo
            ? asset('storage/' . $this->photo)
            : null;
    }
}
