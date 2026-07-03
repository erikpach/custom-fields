<?php

declare(strict_types=1);

namespace Relaticle\CustomFields\Tests\Fixtures\Enums;

use Filament\Support\Contracts\HasLabel;

enum PostStatus: string implements HasLabel
{
    case Draft = 'draft';
    case Published = 'published';

    public function getLabel(): string
    {
        return match ($this) {
            self::Draft => 'Draft label',
            self::Published => 'Published label',
        };
    }
}
