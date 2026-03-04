<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BonusDistribution extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'month',
        'year',
        'total_system_revenue',
        'bonus_fund',
        'personal_revenue',
        'branch_count',
        'qualified_branches',
        'bonus_amount',
        'is_qualified',
        'qualification_reason',
        'created_at',
        'updated_at',
    ];

    /**
     * Get the user who received the bonus
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Check if bonus distribution meets personal revenue condition (>= 5 million VNĐ)
     */
    public function meetsPersonalRevenueCondition(): bool
    {
        return $this->personal_revenue >= 5000000;
    }

    /**
     * Check if bonus distribution has 2 or more qualified branches (>= 250 million VNĐ each)
     */
    public function hasQualifiedBranches(): bool
    {
        return $this->qualified_branches >= 2;
    }

    /**
     * Check if this distribution is qualified for bonus
     */
    public function isQualified(): bool
    {
        return $this->is_qualified;
    }
}
