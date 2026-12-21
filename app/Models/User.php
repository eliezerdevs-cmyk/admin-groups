<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Traits\HasRoles;

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]

class User extends Authenticatable implements FilamentUser
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, HasRoles, Notifiable, SoftDeletes;

    protected $fillable = [
        'name',
        'email',
        'highest_level_education',
        'password',
        // * Datos personales adicionales
        'last_name',
        'second_last_name',
        'gender',
        'marital_status',
        'guard_day',
        'recommendation_letter',
        'birth_date',
        'phone',
        'address',
        'join_date',
        'observations',
        'photo',
        'is_active',
    ];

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
            'birth_date' => 'date',
            'join_date' => 'date',
            'recommendation_letter' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function canAccessPanel(Panel $panel): bool
    {
        // El usuario puede acceder al panel si tiene algún rol que NO sea solo 'registrado'
        return $this->roles()->where('name', '!=', 'registrado')->exists() || $this->hasRole('super_admin');
    }

    public function getFilamentAvatarUrl(): ?string
    {
        return $this->photo ? Storage::disk('private')->url($this->photo) : null;
    }

    public function groups()
    {
        return $this->belongsToMany(Group::class, 'group_user')->withTimestamps();
    }

    public function activities()
    {
        return $this->belongsToMany(Activity::class, 'activity_user')
            ->using(ActivityUser::class)
            ->withPivot(['date_add_to_user_activity', 'recommendation_letter', 'duty'])
            ->withTimestamps();
    }

    public function activityUsers()
    {
        return $this->hasMany(ActivityUser::class, 'user_id');
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }

    public function administeredGroups()
    {
        return $this->hasMany(Group::class, 'admin_user_id');
    }

    public function skills()
    {
        return $this->belongsToMany(Skill::class, 'skill_user')->withTimestamps();
    }

    public function auxiliaryGroups()
    {
        return $this->hasMany(Group::class, 'aux_user_id');
    }

    public function requieresGuardDay()
    {
        return $this->groups()->where('requires_guard_day', true)->exists()
            || $this->activities()->where('requires_guard_day', true)->exists();
    }

    public function getDisplayNameAttribute()
    {
        return $this->full_name ?? $this->name;
    }

    public static function genderOptions(): array
    {
        return [
            'male' => 'Masculino',
            'female' => 'Femenino',
            'other' => 'Otro',
        ];
    }

    public static function maritalStatusOptions(): array
    {
        return [
            'child' => 'Niño/a',
            'young' => 'Joven',
            'single' => 'Solo/a',
            'married_young' => 'Casado/a Chico',
            'married_adult' => 'Casado/a Mediano',
            'married_old' => 'Casado/a Grande',
        ];
    }
}
