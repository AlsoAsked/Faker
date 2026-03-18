<?php

declare(strict_types=1);

namespace Faker\Test\Fixture\Enum;

enum BackedEnum: string
{
    case Assigned = 'assigned';

    case Pending = 'unassigned';

    case Deleted = 'removed';
}
