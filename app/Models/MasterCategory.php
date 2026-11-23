<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MasterCategory extends Model
{
    protected $fillable = [
        'bidang',
        'group',
        'code',
        'name',
        'description',
        'is_active',
    ];

    public static function distributionActivities(?string $current = null): array
    {
        $names = static::where('bidang', '2')->where('group', 'kegiatan_pendistribusian')
            ->where('is_active', true)->orderBy('name')->pluck('name')->all();

        // Preserve an archive's historical name when its catalog entry is retired.
        if ($current !== null && !in_array($current, $names, true)) {
            $names[] = $current;
        }

        return $names;
    }

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }
}
