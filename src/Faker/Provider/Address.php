<?php

namespace Faker\Provider;

class Address extends Base
{
    protected static $citySuffix = ['Ville'];
    protected static $streetSuffix = ['Street'];
    protected static $cityFormats = [
        '{{firstName}}{{citySuffix}}',
    ];
    protected static $streetNameFormats = [
        '{{lastName}} {{streetSuffix}}',
    ];
    protected static $streetAddressFormats = [
        '{{buildingNumber}} {{streetName}}',
    ];
    protected static $addressFormats = [
        '{{streetAddress}} {{postcode}} {{city}}',
    ];

    protected static $buildingNumber = ['%#'];
    protected static $postcode = ['#####'];
    protected static $country = [];

    /**
     * @example 'town'
     *
     * @return string
     */
    public function citySuffix()
    {
        return $this->randomElement(static::$citySuffix);
    }

    /**
     * @example 'Avenue'
     *
     * @return string
     */
    public function streetSuffix()
    {
        return $this->randomElement(static::$streetSuffix);
    }

    /**
     * @example '791'
     *
     * @return string
     */
    public function buildingNumber()
    {
        return $this->numerify($this->randomElement(static::$buildingNumber));
    }

    /**
     * @example 'Sashabury'
     *
     * @return string
     */
    public function city()
    {
        $format = $this->randomElement(static::$cityFormats);

        return $this->generator->parse($format);
    }

    /**
     * @example 'Crist Parks'
     *
     * @return string
     */
    public function streetName()
    {
        $format = $this->randomElement(static::$streetNameFormats);

        return $this->generator->parse($format);
    }

    /**
     * @example '791 Crist Parks'
     *
     * @return string
     */
    public function streetAddress()
    {
        $format = $this->randomElement(static::$streetAddressFormats);

        return $this->generator->parse($format);
    }

    /**
     * @example 86039-9874
     *
     * @return string
     */
    public function postcode()
    {
        return $this->toUpper($this->bothify($this->randomElement(static::$postcode)));
    }

    /**
     * @example '791 Crist Parks, Sashabury, IL 86039-9874'
     *
     * @return string
     */
    public function address()
    {
        $format = $this->randomElement(static::$addressFormats);

        return $this->generator->parse($format);
    }

    /**
     * @example 'Japan'
     *
     * @return string
     */
    public function country()
    {
        return $this->randomElement(static::$country);
    }

    /**
     * Uses signed degrees format (returns a float number between -90 and 90)
     *
     * @example '77.147489'
     *
     * @param float|int $min
     * @param float|int $max
     *
     * @return float
     */
    public function latitude($min = -90, $max = 90)
    {
        return $this->randomFloat(6, $min, $max);
    }

    /**
     * Uses signed degrees format (returns a float number between -180 and 180)
     *
     * @example '86.211205'
     *
     * @param float|int $min
     * @param float|int $max
     *
     * @return float
     */
    public function longitude($min = -180, $max = 180)
    {
        return $this->randomFloat(6, $min, $max);
    }

    /**
     * @example array('77.147489', '86.211205')
     *
     * @return float[]
     */
    public function localCoordinates()
    {
        return [
            'latitude' => $this->latitude(),
            'longitude' => $this->longitude(),
        ];
    }
}
