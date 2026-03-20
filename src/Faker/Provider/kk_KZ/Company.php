<?php

namespace Faker\Provider\kk_KZ;

class Company extends \Faker\Provider\Company
{
    protected static $companyNameFormats = [
        '{{companyPrefix}} {{companyNameElement}}',
        '{{companyPrefix}} {{companyNameElement}}{{companyNameElement}}',
        '{{companyPrefix}} {{companyNameElement}}{{companyNameElement}}{{companyNameElement}}',
        '{{companyPrefix}} {{companyNameElement}}{{companyNameElement}}{{companyNameElement}}{{companyNameSuffix}}',
    ];

    protected static $companyPrefixes = [
        'АҚ', 'ЖШС', 'ЖАҚ',
    ];

    protected static $companyNameSuffixes = [
        'Құрылыс', 'Машина', 'Бұзу', '-М', 'Лизинг', 'Страх', 'Ком', 'Телеком',
    ];

    protected static $companyElements = [
        'Қазақ', 'Кітап', 'Цемент', 'Лифт', 'Креп', 'Авто', 'Теле', 'Транс', 'Алмаз', 'Метиз',
        'Мотор', 'Қаз', 'Тех', 'Сантех', 'Алматы', 'Астана', 'Электро',
    ];

    /**
     * @example 'ЖШС АлматыТелеком'
     */
    public function company()
    {
        $format = $this->randomElement(static::$companyNameFormats);

        return $this->generator->parse($format);
    }

    public function companyPrefix()
    {
        return $this->randomElement(static::$companyPrefixes);
    }

    public function companyNameElement()
    {
        return $this->randomElement(static::$companyElements);
    }

    public function companyNameSuffix()
    {
        return $this->randomElement(static::$companyNameSuffixes);
    }

    /**
     * National Business Identification Numbers
     *
     * @see   http://egov.kz/wps/portal/Content?contentPath=%2Fegovcontent%2Fbus_business%2Ffor_businessmen%2Farticle%2Fbusiness_identification_number&lang=en
     *
     * @return string 12 digits, like 150140000019
     */
    public function businessIdentificationNumber(?\DateTime $registrationDate = null)
    {
        if (!$registrationDate) {
            $registrationDate = $this->generator->dateTimeThisYear();
        }

        $dateAsString = $registrationDate->format('ym');
        $legalEntityType = (string) $this->numberBetween(4, 6);
        $legalEntityAdditionalType = (string) $this->numberBetween(0, 3);
        $randomDigits = (string) $this->numerify('######');

        return $dateAsString . $legalEntityType . $legalEntityAdditionalType . $randomDigits;
    }
}
