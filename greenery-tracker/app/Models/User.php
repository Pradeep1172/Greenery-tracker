<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

use Illuminate\Contracts\Auth\MustVerifyEmail;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasFactory, Notifiable;

    public const ROLE_ADMIN = 'admin';

    public const ROLE_PROPOSER = 'proposer';

    public const ROLE_CITIZEN = 'citizen';

    public const STATUS_PENDING = 'pending';

    public const STATUS_APPROVED = 'approved';

    public const STATUS_REJECTED = 'rejected';

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'organization_id',
        'phone',
        'city',
        'state',
        'status',
        'rejection_reason',
    ];

    public function organization(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function plantationEvents(): HasMany
    {
        return $this->hasMany(PlantationEvent::class);
    }

    public function participations(): HasMany
    {
        return $this->hasMany(EventParticipation::class);
    }

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function isProposer(): bool
    {
        return $this->role === self::ROLE_PROPOSER;
    }

    public function isCitizen(): bool
    {
        return $this->role === self::ROLE_CITIZEN;
    }

    public function isApproved(): bool
    {
        return $this->status === self::STATUS_APPROVED;
    }

    public function isPending(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }

    public function roleLabel(): string
    {
        return match ($this->role) {
            self::ROLE_ADMIN => 'Administrator',
            self::ROLE_PROPOSER => 'Event Proposer',
            self::ROLE_CITIZEN => 'Citizen',
            default => ucfirst($this->role),
        };
    }

    public function organizationLabel(): ?string
    {
        return $this->organization ? $this->organization->name : null;
    }

    public static function rolesForRegistration(): array
    {
        return [
            self::ROLE_PROPOSER => 'Proposer (Community Leader / Environmental Org)',
            self::ROLE_CITIZEN => 'Citizen (Volunteer)',
        ];
    }

    public static function organizationTypes(): array
    {
        return [
            Organization::TYPE_COMMUNITY_LEADER => 'Community Leader',
            Organization::TYPE_ENVIRONMENTAL => 'Environmental Organization',
        ];
    }
}
