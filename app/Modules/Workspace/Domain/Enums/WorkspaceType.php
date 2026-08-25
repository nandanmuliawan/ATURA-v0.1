<?php

namespace App\Modules\Workspace\Domain\Enums;

enum WorkspaceType: string
{
    case Personal = 'personal';
    case Team = 'team';

    public function label(): string
    {
        return match ($this) {
            self::Personal => 'Personal',
            self::Team => 'Tim',
        };
    }
}
