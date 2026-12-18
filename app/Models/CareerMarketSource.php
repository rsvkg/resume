<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CareerMarketSource extends Model
{
    protected $fillable = ['name', 'provider_type', 'source_url', 'methodology', 'last_collected_at', 'is_active'];

    protected function casts(): array
    {
        return ['last_collected_at' => 'datetime', 'is_active' => 'boolean'];
    }

    public function snapshots(): HasMany
    {
        return $this->hasMany(JobMarketSnapshot::class);
    }
}
