<?php

declare(strict_types=1);

namespace Faker\Provider\mn_MN;

class PhoneNumber extends \Faker\Provider\PhoneNumber
{
    protected static $formats = [
        '9#######',
        '8#######',
        '7#######',
        '3#####',
    ];
}
