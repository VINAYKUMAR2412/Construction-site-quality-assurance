<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ConstructionSite extends Model
{
    protected $fillable = ['name','location','client_name','start_date','expected_end_date','description','status','user_id'];

    protected $casts = ['start_date'=>'date','expected_end_date'=>'date'];

    public function updates(): HasMany { return $this->hasMany(ConstructionUpdate::class, 'site_id'); }
    public function user(): BelongsTo { return $this->belongsTo(User::class); }

    public function getAvgProgressAttribute(): int
    {
        return $this->updates->count() > 0 ? (int) round($this->updates->avg('progress_percentage')) : 0;
    }

    public function getLatestProgressAttribute(): int
    {
        $latest = $this->updates->sortByDesc('report_date')->first();
        return $latest ? $latest->progress_percentage : 0;
    }

    public function getTotalWorkersAttribute(): int { return $this->updates->sum('workers_count'); }
    public function getUpdateCountAttribute(): int { return $this->updates->count(); }
}
