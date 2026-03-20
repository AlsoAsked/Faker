<?php

namespace Faker;

use Faker\Extension\Extension;
use Random\Randomizer;

/**
 * This generator returns a default value for all called properties
 * and methods. It works with Faker\Generator::optional().
 *
 * @mixin Generator
 */
class ChanceGenerator
{
    private $generator;
    private $weight;
    protected $default;
    private Randomizer $randomizer;

    /**
     * @param Extension|Generator $generator
     */
    public function __construct($generator, float $weight, $default = null, Randomizer $randomizer)
    {
        $this->default = $default;
        $this->generator = $generator;
        $this->weight = $weight;
        $this->randomizer = $randomizer;
    }

    public function ext(string $id)
    {
        return new self($this->generator->ext($id), $this->weight, $this->default, $this->randomizer);
    }

    /**
     * Catch and proxy all generator calls but return only valid values
     *
     * @param string $attribute
     *
     * @deprecated Use a method instead.
     */
    public function __get($attribute)
    {
        trigger_deprecation('fakerphp/faker', '1.14', 'Accessing property "%s" is deprecated, use "%s()" instead.', $attribute, $attribute);

        return $this->__call($attribute, []);
    }

    /**
     * @param string $name
     * @param array  $arguments
     */
    public function __call($name, $arguments)
    {
        if ($this->randomizer->getInt(1, 100) <= (100 * $this->weight)) {
            return call_user_func_array([$this->generator, $name], $arguments);
        }

        return $this->default;
    }
}
