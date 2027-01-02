<?php

namespace App\Enums;

use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
enum UserSort: string
{
    case Newest = 'newest';
    case Oldest = 'oldest';
    case NameAsc = 'name_asc';
    case NameDesc = 'name_desc';
    case EmailAsc = 'email_asc';
    case EmailDesc = 'email_desc';

    /** @return array{string, 'asc'|'desc'} */
    public function orderBy(): array
    {
        return match ($this) {
            self::Newest => ['users.created_at', 'desc'],
            self::Oldest => ['users.created_at', 'asc'],
            self::NameAsc => ['users.name', 'asc'],
            self::NameDesc => ['users.name', 'desc'],
            self::EmailAsc => ['users.email', 'asc'],
            self::EmailDesc => ['users.email', 'desc'],
        };
    }
}
