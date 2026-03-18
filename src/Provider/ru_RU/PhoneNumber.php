<?php

declare(strict_types=1);

namespace Faker\Provider\ru_RU;

class PhoneNumber extends \Faker\Provider\PhoneNumber
{
    protected static $formats = [
        '(812) ###-##-##',
        '(495) ###-####',
        '+7 (922) ###-####',
        '(35222) ##-####',
        '8-800-###-####',
    ];
}
