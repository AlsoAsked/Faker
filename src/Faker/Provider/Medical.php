<?php

namespace Faker\Provider;

class Medical extends Base
{
    protected static $bloodTypes = ['A', 'AB', 'B', 'O'];

    protected static $bloodRhFactors = ['+', '-'];

    /**
     * @example 'AB'
     */
    public function bloodType(): string
    {
        return $this->randomElement(static::$bloodTypes);
    }

    /**
     * @example '+'
     */
    public function bloodRh(): string
    {
        return $this->randomElement(static::$bloodRhFactors);
    }

    /**
     * @example 'AB+'
     */
    public function bloodGroup(): string
    {
        return $this->generator->parse('{{bloodType}}{{bloodRh}}');
    }
}
