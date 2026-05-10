<?php

namespace App\Models;

#manual_insert
use Illuminate\Database\Eloquent\Casts\Attribute;
use App\Helpers\NameHelper;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

#[Fillable(['first_name', 'middle_name', 'last_name', 'suffix', 'email', 'password', 'remember_token'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }


    // Mutators for automatic normalization

    protected function setFirstNameAttribute($value)
    {
        $this->attributes['first_name'] = NameHelper::normalize($value);
    }

    protected function setMiddleNameAttribute($value)
    {
        if (is_null($value) || trim($value) === '') {
            $this->attributes['middle_name'] = null;
            return;
        }

        $this->attributes['middle_name'] = NameHelper::normalize($value);
    }

    protected function setLastNameAttribute($value)
    {
        $this->attributes['last_name'] = NameHelper::normalize($value);
    }

    protected function setSuffixAttribute($value)
    {
        if (is_null($value) || trim($value) === '') {
            $this->attributes['suffix'] = null;
            return;
        }

        $normalized = NameHelper::normalize($value);

        // Ensure common suffixes have a trailing period if missing (e.g., Jr -> Jr.)
        if (preg_match('/^(Jr|Sr)$/i', $normalized) && !preg_match('/\.$/', $normalized)) {
            $normalized .= '.';
        }

        $this->attributes['suffix'] = $normalized;
    }


    // NEW: Email mutator
    protected function setEmailAttribute($value)
    {
        $this->attributes['email'] = strtolower(trim($value));
    }


    /**
     * Get the user's full name formatted as "First M. Last Suffix".
     * Uses the normalized stored parts.
     *
     * @return string
     */
    public function fullName()
    {
        $middleInitial = $this->middle_name ? mb_substr($this->middle_name, 0, 1, 'UTF-8') . '. ' : '';

        return trim($this->first_name . ' ' . $middleInitial . $this->last_name . ' ' . $this->suffix);
    }


    public function customName(){
        $reverseName = $this->last_name . ' ' . substr($this->first_name, 0, 1) . '.';

        return $reverseName;    
    }



    public function hey(){
    
    }


    /**
     * Get the user's initials
     */
    public function initials(): string
    {
        return Str::of($this->name)
            ->explode(' ')
            ->take(2)
            ->map(fn($word) => Str::substr($word, 0, 1))
            ->implode('');
    }
}


