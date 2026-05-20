<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ConstructionUpdate extends Model
{
    protected $fillable = [
        'site_name','report_date','weather','temperature','work_completed',
        'progress_percentage','workers_count','equipment_used','materials_used',
        'issues','safety_incidents','supervisor_name','status','notes','photo_path',
        'site_id','user_id','qa_inspector_name','quality_rating','defects_found',
        'inspections_passed','inspections_failed','compliance_status','qa_comments'
    ];

    protected $casts = [
        'report_date'=>'date','progress_percentage'=>'integer',
        'workers_count'=>'integer','safety_incidents'=>'integer','temperature'=>'integer',
        'quality_rating'=>'integer','defects_found'=>'integer','inspections_passed'=>'integer',
        'inspections_failed'=>'integer',
    ];

    public function site(): BelongsTo { return $this->belongsTo(ConstructionSite::class, 'site_id'); }
    public function user(): BelongsTo { return $this->belongsTo(User::class); }

    public function getStatusLabelAttribute(): string
    {
        return match($this->status){
            'on_track'=>'On Track','delayed'=>'Delayed','ahead'=>'Ahead','halted'=>'Halted',
            default=>ucfirst($this->status),
        };
    }

    public function getComplianceLabelAttribute(): string
    {
        return match($this->compliance_status){
            'compliant'=>'Compliant','under_review'=>'Under Review','non_compliant'=>'Non-Compliant',
            default=>ucfirst($this->compliance_status??'compliant'),
        };
    }

    public function getQualityStarsAttribute(): string
    {
        if (!$this->quality_rating) return '—';
        return str_repeat('★', $this->quality_rating) . str_repeat('☆', 5 - $this->quality_rating);
    }

    public function getWeatherIconAttribute(): string
    {
        return match(strtolower($this->weather??'')){
            'sunny'=>'☀️','cloudy'=>'☁️','rainy'=>'🌧️','stormy'=>'⛈️',
            'windy'=>'💨','snowy'=>'❄️',default=>'—',
        };
    }
}
