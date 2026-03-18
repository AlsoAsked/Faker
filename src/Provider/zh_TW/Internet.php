<?php

declare(strict_types=1);

namespace Faker\Provider\zh_TW;

/**
 * @deprecated Use {@link \Faker\Provider\Internet} instead
 * @see \Faker\Provider\Internet
 */
class Internet extends \Faker\Provider\Internet
{
    /**
     * @deprecated Use {@link \Faker\Provider\Internet::userName()} instead
     * @see \Faker\Provider\Internet::userName()
     */
    public function userName(): string
    {
        return parent::userName();
    }

    /**
     * @deprecated Use {@link \Faker\Provider\Internet::domainWord()} instead
     * @see \Faker\Provider\Internet::domainWord()
     */
    public function domainWord(): string
    {
        return parent::domainWord();
    }
}
