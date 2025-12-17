<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Models\Models\Department;
use App\Models\Models\Official;
use App\Models\Models\Award;
use App\Models\Models\Barangay;
use App\Models\Models\News;
use App\Models\Models\Event;
use App\Models\Models\TransparencyDoc;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'role',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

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

    /*public function news()
    {
        return $this->hasMany(\App\Models\Models\News::class, 'author_id');
    }*/

    public function news()
    {
        return $this->hasMany(News::class);
    }

    public function events()
    {
        return $this->hasMany(Event::class);
    }

    public function media()
    {
        return $this->hasMany(\App\Models\Models\Media::class, 'uploaded_by');
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isEditor(): bool
    {
        return $this->role === 'editor';
    }

    public function isViewer(): bool
    {
        return $this->role === 'viewer';
    }

    public function departments()
    {
        return $this->hasMany(Department::class);
    }

    public function awards()
    {
        return $this->hasMany(Award::class);
    }

    public function officials()
    {
        return $this->hasMany(Official::class);
    }

    public function barangays()
    {
        return $this->hasMany(Barangay::class);
    }

    public function tranparencydocs()
    {
        return $this->hasMany(TransparencyDoc::class);
    }
}
