<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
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

    // =============================================
    // CEK ROLE USER
    // =============================================
    public function hasRole($role)
    {
        return $this->role === $role;
    }

    // =============================================
    // SCOPE UNTUK FILTER ROLE
    // =============================================
    public function scopeRole($query, $role)
    {
        return $query->where('role', $role);
    }

    // =============================================
    // CEK APAKAH USER ADALAH ADMIN
    // =============================================
    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    // =============================================
    // CEK APAKAH USER ADALAH PUSTAKAWAN
    // =============================================
    public function isPustakawan()
    {
        return $this->role === 'pustakawan';
    }

    // =============================================
    // CEK APAKAH USER ADALAH ANGGOTA
    // =============================================
    public function isAnggota()
    {
        return $this->role === 'user';
    }

    // =============================================
    // CEK APAKAH USER ADALAH CUSTOMER PRODUK
    // =============================================
    public function isCustomerProduk()
    {
        return $this->role === 'customer_produk';
    }
}