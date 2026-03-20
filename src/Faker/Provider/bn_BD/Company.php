<?php

namespace Faker\Provider\bn_BD;

class Company extends \Faker\Provider\Company
{
    protected static $formats = [
        '{{companyName}} {{companyType}}',
    ];

    protected static $names = [
        'রহিম', 'করিম', 'বাবলু',
    ];

    protected static $types = [
        'সিমেন্ট', 'সার', 'ঢেউটিন',
    ];

    public function companyType()
    {
        return $this->randomElement(static::$types);
    }

    public function companyName()
    {
        return $this->randomElement(static::$names);
    }
}
