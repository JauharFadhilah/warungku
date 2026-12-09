<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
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
        'staff_code',
        'name',
        'email',
        'phone',
        'whatsapp',
        'password',
        'role',
        'branch_id',
        'branch',
        'status',
        'photo',
        'joined_at',
        'avatar_theme',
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

    /**
     * Menentukan apakah pengguna memiliki peran admin.
     */
    public function isAdmin(): bool
    {
        return strtolower((string) $this->role) === 'admin';
    }

    /**
     * Menentukan apakah pengguna memiliki peran kasir (termasuk akun staf legacy 'user').
     */
    public function isKasir(): bool
    {
        return in_array(strtolower((string) $this->role), ['kasir', 'user'], true);
    }

    /**
     * Memeriksa apakah pengguna memiliki salah satu peran yang diizinkan.
     */
    public function hasRole(string ...$roles): bool
    {
        $normalizedRole = strtolower((string) $this->role);
        $allowedRoles = array_map(static fn (string $role): string => strtolower(trim($role)), $roles);

        if (in_array($normalizedRole, $allowedRoles, true)) {
            return true;
        }

        return $normalizedRole === 'user' && in_array('kasir', $allowedRoles, true);
    }

    /**
     * Menentukan apakah akun pengguna berstatus aktif.
     */
    public function isActive(): bool
    {
        $status = trim((string) ($this->status ?? ''));

        return $status === '' || strtolower($status) === 'aktif';
    }

    /**
     * Label status akun yang seragam untuk tampilan UI ('Aktif' atau 'Nonaktif').
     */
    public function statusLabel(): string
    {
        return $this->isActive() ? 'Aktif' : 'Nonaktif';
    }

    /**
     * Relasi transaksi kasir yang diproses oleh pengguna ini.
     */
    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    /**
     * Kunci peran untuk tampilan manajemen staf ('admin' atau 'kasir').
     */
    public function roleKey(): string
    {
        return $this->isAdmin() ? 'admin' : 'kasir';
    }

    /**
     * Label peran yang ditampilkan pada UI.
     */
    public function roleLabel(): string
    {
        return $this->isAdmin() ? 'Administrator Cabang' : 'Kasir POS';
    }

    /**
     * Kode staf tampilan, dengan fallback berbasis ID jika belum diisi.
     */
    public function displayStaffCode(): string
    {
        return $this->staff_code ?: 'STF-'.str_pad((string) $this->id, 3, '0', STR_PAD_LEFT);
    }

    /**
     * Label waktu bergabung yang ringkas.
     */
    public function joinedLabel(): string
    {
        if ($this->joined_at) {
            return $this->joined_at;
        }

        $date = $this->created_at ?? now();

        return $date->locale('id')->translatedFormat('M Y');
    }

    /**
     * URL publik foto profil staf jika tersedia.
     */
    public function photoUrl(): ?string
    {
        if (! $this->photo) {
            return null;
        }

        if (str_starts_with($this->photo, 'http://') || str_starts_with($this->photo, 'https://') || str_starts_with($this->photo, '/')) {
            return $this->photo;
        }

        $relativePath = ltrim($this->photo, '/');
        if (str_starts_with($relativePath, 'storage/')) {
            $relativePath = substr($relativePath, strlen('storage/'));
        }

        return asset('media/'.$relativePath);
    }

    /**
     * Inisial 1-2 huruf dari nama staf.
     */
    public function initials(): string
    {
        $parts = preg_split('/\s+/', trim($this->name)) ?: [];
        $letters = '';
        foreach (array_slice($parts, 0, 2) as $part) {
            $letters .= mb_strtoupper(mb_substr($part, 0, 1));
        }

        return $letters !== '' ? $letters : 'WK';
    }
}
