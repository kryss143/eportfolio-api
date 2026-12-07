<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class ProfileCard extends Model
{
    /**
     * Fixed key for the singleton record — same create-once pattern as
     * Skill::SINGLETON_KEY, so racing first saves cannot duplicate the card.
     */
    public const SINGLETON_KEY = 'profile-card-singleton';

    public const STATUS_WORKING = 'working';

    public const STATUS_OPEN_FOR_WORK = 'open_for_work';

    protected $connection = 'mongodb';

    protected $collection = 'profile_cards';

    protected $fillable = [
        'key',
        'status',
        'company',
        'techStack',
        'experienceYears',
    ];

    protected $casts = [
        // 'json' (not 'array') avoids the MongoDB package's deprecated
        // array cast, matching Skill's stored list fields.
        'techStack' => 'json',
        'experienceYears' => 'integer',
    ];

    public static function singleton(): self
    {
        return static::firstOrCreate(
            ['key' => self::SINGLETON_KEY],
            [
                'status' => self::STATUS_WORKING,
                'techStack' => [],
                'experienceYears' => null,
            ]
        );
    }

    /**
     * Status label and bullet colour for the floating badge.
     *
     * Green means available (open for work); red means currently employed.
     *
     * @return array{label: string, dot: string}
     */
    public function statusBadge(): array
    {
        return match ($this->status) {
            self::STATUS_OPEN_FOR_WORK => [
                'label' => 'Open for Work',
                'dot' => 'bg-emerald-400',
            ],
            default => [
                'label' => 'Working',
                'dot' => 'bg-red-400',
            ],
        };
    }

    /**
     * Full badge text, e.g. "Working at Acme" when a company is set.
     */
    public function statusLabel(): string
    {
        // "Open for Work" is the status option; once the company is dropped the
        // badge reads "Open to Work" (e.g. on the landing hero).
        $label = $this->statusBadge()['label'];
        if ($this->status === self::STATUS_OPEN_FOR_WORK) {
            $label = 'Open to Work';
        }
        $company = is_string($this->company) ? trim($this->company) : '';

        return $company === '' ? $label : "{$label} at {$company}";
    }
}
