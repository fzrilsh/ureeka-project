<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum AchievementLevel: string implements HasColor, HasLabel
{
    case INTERNATIONAL = 'international';
    case NATIONAL = 'national';
    case REGIONAL = 'regional';
    case LOCAL = 'local';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::INTERNATIONAL => 'International Level',
            self::NATIONAL => 'National Level',
            self::REGIONAL => 'Regional Level',
            self::LOCAL => 'Local / University Level',
        };
    }

    public function getColor(): string|array|null
    {
        return match ($this) {
            self::INTERNATIONAL => 'info',
            self::NATIONAL => 'danger',
            self::REGIONAL => 'success',
            self::LOCAL => 'gray',
        };
    }

    public function badgeClasses(): string
    {
        return match ($this) {
            self::INTERNATIONAL => 'bg-blue-50 text-blue-600 border-blue-100',
            self::NATIONAL => 'bg-red-50 text-red-600 border-red-100',
            self::REGIONAL => 'bg-green-50 text-green-600 border-green-100',
            self::LOCAL => 'bg-slate-100 text-slate-600 border-slate-200',
        };
    }
}
