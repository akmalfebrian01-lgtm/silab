<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    use HasFactory;

    protected $table = 'activity_logs';

    protected $fillable = [
        'user_type',
        'user_id',
        'user_name',
        'action',
        'description',
        'ip_address',
    ];

    public static function log($userType, $userName, $action, $description, $userId = null)
    {
        return self::create([
            'user_type' => $userType,
            'user_id' => $userId,
            'user_name' => $userName,
            'action' => $action,
            'description' => $description,
            'ip_address' => request()->ip(),
        ]);
    }

    public function getUserTypeBadgeAttribute()
    {
        return match(strtolower($this->user_type)) {
            'admin' => '<span class="badge bg-dark"><i class="fas fa-user-shield me-1"></i> Admin</span>',
            'guru' => '<span class="badge bg-primary"><i class="fas fa-chalkboard-teacher me-1"></i> Guru</span>',
            'siswa' => '<span class="badge bg-success"><i class="fas fa-user-graduate me-1"></i> Siswa</span>',
            default => '<span class="badge bg-secondary">' . ucfirst($this->user_type) . '</span>',
        };
    }
}
