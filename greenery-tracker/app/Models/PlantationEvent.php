<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PlantationEvent extends Model
{
    use HasFactory;

    public const STATUS_PUBLISHED = 'published';

    public const STATUS_CANCELLED = 'cancelled';

    public const STATUS_COMPLETED = 'completed';

    protected $fillable = [
        'user_id',
        'title',
        'description',
        'location_name',
        'city',
        'state',
        'tree_type_id',
        'trees_count',
        'planting_date',
        'planting_time',
        'status',
        'max_participants',
        'contact_phone',
        'contact_email',
        'image_path',
    ];

    public function treeType(): BelongsTo
    {
        return $this->belongsTo(TreeType::class);
    }

    public function feedbacks(): HasMany
    {
        return $this->hasMany(Feedback::class);
    }

    protected function casts(): array
    {
        return [
            'planting_date' => 'date',
            'trees_count' => 'integer',
            'max_participants' => 'integer',
        ];
    }

    public function proposer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function participations(): HasMany
    {
        return $this->hasMany(EventParticipation::class);
    }

    public function participantsCount(): int
    {
        return $this->participations()->where('status', EventParticipation::STATUS_CONFIRMED)->count();
    }

    public function hasCapacity(): bool
    {
        if ($this->max_participants === null) {
            return true;
        }

        return $this->participantsCount() < $this->max_participants;
    }

    public function isPublished(): bool
    {
        return in_array($this->status, [self::STATUS_PUBLISHED, self::STATUS_COMPLETED]);
    }

    public function fullLocation(): string
    {
        return trim("{$this->location_name}, {$this->city}, {$this->state}");
    }
}
