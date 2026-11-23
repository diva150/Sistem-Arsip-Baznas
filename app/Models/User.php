<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'username',
        'password',
        'role_id',
        'nip',
        'phone',
        'avatar',
        'is_active',
        'last_login_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'last_login_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    public function hasRole(string|array $roles): bool
    {
        if (!$this->role) {
            return false;
        }

        $roles = (array) $roles;
        return in_array($this->role->name, $roles);
    }

    public function homeRoute(): string
    {
        abort_unless($this->is_active, 403, 'Akun Anda tidak aktif.');

        return match ($this->role?->name) {
            'admin', 'ketua', 'waka_2', 'pelaksana_pendistribusian' => 'dashboard',
            'waka_1', 'pelaksana_pengumpulan' => 'bidang1.penerimaan.index',
            'pelaksana_pelaporan_perencanaan' => 'bidang1.perencanaan.index',
            'pelaksana_pendayagunaan' => 'dashboard',
            'waka_3', 'pelaksana_keuangan', 'pelaksana_pelaporan_keuangan' => 'bidang3.laporan.index',
            'pelaksana_administrasi' => 'bidang4.surat-masuk.index',
            default => abort(403, 'Jabatan Anda tidak memiliki akses sistem.'),
        };
    }

    public function isAdmin(): bool
    {
        return $this->hasRole('admin');
    }

    public function isKetua(): bool
    {
        return $this->hasRole('ketua');
    }

    /**
     * Check if user has read/access to a specific bidang ('1', '2', '3', '4')
     */
    public function canAccessBidang(string $bidang): bool
    {
        if ($this->isAdmin() || $this->isKetua()) {
            return true;
        }

        $roleName = $this->role?->name;

        return match ($bidang) {
            '1' => in_array($roleName, ['waka_1', 'pelaksana_pengumpulan', 'pelaksana_pelaporan_perencanaan', 'waka_3', 'pelaksana_keuangan', 'pelaksana_pelaporan_keuangan']),
            '2' => in_array($roleName, ['waka_2', 'pelaksana_pendistribusian', 'pelaksana_pendayagunaan', 'waka_3', 'pelaksana_keuangan', 'pelaksana_pelaporan_keuangan']),
            '3' => in_array($roleName, ['waka_3', 'pelaksana_keuangan', 'pelaksana_pelaporan_keuangan']),
            '4' => in_array($roleName, ['pelaksana_administrasi']),
            default => false,
        };
    }

    /**
     * Check if user has write/edit permissions for a specific bidang ('1', '2', '3', '4')
     */
    public function canEditBidang(string $bidang): bool
    {
        if ($this->isAdmin()) {
            return true;
        }

        $roleName = $this->role?->name;

        return match ($bidang) {
            '1' => in_array($roleName, ['pelaksana_pengumpulan', 'pelaksana_pelaporan_perencanaan']),
            '2' => in_array($roleName, ['pelaksana_pendistribusian', 'pelaksana_pendayagunaan']),
            '3' => in_array($roleName, ['pelaksana_keuangan', 'pelaksana_pelaporan_keuangan']),
            '4' => in_array($roleName, ['pelaksana_administrasi']),
            default => false,
        };
    }
}
