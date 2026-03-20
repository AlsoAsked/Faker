<?php

namespace Faker\Provider;

class UserAgent extends Base
{
    protected static $userAgents = ['firefox', 'chrome', 'internetExplorer', 'opera', 'safari', 'msedge'];

    protected static $windowsPlatformTokens = [
        'Windows NT 6.2', 'Windows NT 6.1', 'Windows NT 6.0', 'Windows NT 5.2', 'Windows NT 5.1',
        'Windows NT 5.01', 'Windows NT 5.0', 'Windows NT 4.0', 'Windows 98; Win 9x 4.90', 'Windows 98',
        'Windows 95', 'Windows CE',
    ];

    /**
     * Possible processors on Linux
     */
    protected static $linuxProcessor = ['i686', 'x86_64'];

    /**
     * Mac processors (it also added U;)
     */
    protected static $macProcessor = ['Intel', 'PPC', 'U; Intel', 'U; PPC'];

    /**
     * Add as many languages as you like.
     */
    protected static $lang = ['en-US', 'sl-SI', 'nl-NL'];

    /**
     * Generate mac processor
     *
     * @return string
     */
    public function macProcessor()
    {
        return $this->randomElement(static::$macProcessor);
    }

    /**
     * Generate linux processor
     *
     * @return string
     */
    public function linuxProcessor()
    {
        return $this->randomElement(static::$linuxProcessor);
    }

    /**
     * Generate a random user agent
     *
     * @example 'Mozilla/5.0 (Windows CE) AppleWebKit/5350 (KHTML, like Gecko) Chrome/13.0.888.0 Safari/5350'
     *
     * @return string
     */
    public function userAgent()
    {
        $userAgentName = $this->randomElement(static::$userAgents);

        return $this->$userAgentName();
    }

    /**
     * Generate Chrome user agent
     *
     * @example 'Mozilla/5.0 (Macintosh; PPC Mac OS X 10_6_5) AppleWebKit/5312 (KHTML, like Gecko) Chrome/14.0.894.0 Safari/5312'
     *
     * @return string
     */
    public function chrome()
    {
        $saf = $this->numberBetween(531, 536) . $this->numberBetween(0, 2);

        $platforms = [
            '(' . $this->linuxPlatformToken() . ") AppleWebKit/$saf (KHTML, like Gecko) Chrome/" . $this->numberBetween(36, 40) . '.0.' . $this->numberBetween(800, 899) . ".0 Mobile Safari/$saf",
            '(' . $this->windowsPlatformToken() . ") AppleWebKit/$saf (KHTML, like Gecko) Chrome/" . $this->numberBetween(36, 40) . '.0.' . $this->numberBetween(800, 899) . ".0 Mobile Safari/$saf",
            '(' . $this->macPlatformToken() . ") AppleWebKit/$saf (KHTML, like Gecko) Chrome/" . $this->numberBetween(36, 40) . '.0.' . $this->numberBetween(800, 899) . ".0 Mobile Safari/$saf",
        ];

        return 'Mozilla/5.0 ' . $this->randomElement($platforms);
    }

    /**
     * Generate Edge user agent
     *
     * @example 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/99.0.4844.82 Safari/537.36 Edg/99.0.1150.36'
     *
     * @return string
     */
    public function msedge()
    {
        $saf = $this->numberBetween(531, 537) . '.' . $this->numberBetween(0, 2);
        $chrv = $this->numberBetween(79, 99) . '.0';

        $platforms = [
            '(' . $this->windowsPlatformToken() . ") AppleWebKit/$saf (KHTML, like Gecko) Chrome/$chrv" . '.' . $this->numberBetween(4000, 4844) . '.' . $this->numberBetween(10, 99) . " Safari/$saf Edg/$chrv" . $this->numberBetween(1000, 1146) . '.' . $this->numberBetween(0, 99),
            '(' . $this->macPlatformToken() . ") AppleWebKit/$saf (KHTML, like Gecko) Chrome/$chrv" . '.' . $this->numberBetween(4000, 4844) . '.' . $this->numberBetween(10, 99) . " Safari/$saf Edg/$chrv" . $this->numberBetween(1000, 1146) . '.' . $this->numberBetween(0, 99),
            '(' . $this->linuxPlatformToken() . ") AppleWebKit/$saf (KHTML, like Gecko) Chrome/$chrv" . '.' . $this->numberBetween(4000, 4844) . '.' . $this->numberBetween(10, 99) . " Safari/$saf EdgA/$chrv" . $this->numberBetween(1000, 1146) . '.' . $this->numberBetween(0, 99),
            '(' . $this->iosMobileToken() . ") AppleWebKit/$saf (KHTML, like Gecko) Version/15.0 EdgiOS/$chrv" . $this->numberBetween(1000, 1146) . '.' . $this->numberBetween(0, 99) . " Mobile/15E148 Safari/$saf",
        ];

        return 'Mozilla/5.0 ' . $this->randomElement($platforms);
    }

    /**
     * Generate Firefox user agent
     *
     * @example 'Mozilla/5.0 (X11; Linuxi686; rv:7.0) Gecko/20101231 Firefox/3.6'
     *
     * @return string
     */
    public function firefox()
    {
        $ver = 'Gecko/' . date('Ymd', $this->numberBetween(strtotime('2010-1-1'), time())) . ' Firefox/' . $this->numberBetween(35, 37) . '.0';

        $platforms = [
            '(' . $this->windowsPlatformToken() . '; ' . $this->randomElement(static::$lang) . '; rv:1.9.' . $this->numberBetween(0, 2) . '.20) ' . $ver,
            '(' . $this->linuxPlatformToken() . '; rv:' . $this->numberBetween(5, 7) . '.0) ' . $ver,
            '(' . $this->macPlatformToken() . ' rv:' . $this->numberBetween(2, 6) . '.0) ' . $ver,
        ];

        return 'Mozilla/5.0 ' . $this->randomElement($platforms);
    }

    /**
     * Generate Safari user agent
     *
     * @example 'Mozilla/5.0 (Macintosh; U; PPC Mac OS X 10_7_1 rv:3.0; en-US) AppleWebKit/534.11.3 (KHTML, like Gecko) Version/4.0 Safari/534.11.3'
     *
     * @return string
     */
    public function safari()
    {
        $saf = $this->numberBetween(531, 535) . '.' . $this->numberBetween(1, 50) . '.' . $this->numberBetween(1, 7);

        if ($this->generator->boolean()) {
            $ver = $this->numberBetween(4, 5) . '.' . $this->numberBetween(0, 1);
        } else {
            $ver = $this->numberBetween(4, 5) . '.0.' . $this->numberBetween(1, 5);
        }

        $mobileDevices = [
            'iPhone; CPU iPhone OS',
            'iPad; CPU OS',
        ];

        $platforms = [
            '(Windows; U; ' . $this->windowsPlatformToken() . ") AppleWebKit/$saf (KHTML, like Gecko) Version/$ver Safari/$saf",
            '(' . $this->macPlatformToken() . ' rv:' . $this->numberBetween(2, 6) . '.0; ' . $this->randomElement(static::$lang) . ") AppleWebKit/$saf (KHTML, like Gecko) Version/$ver Safari/$saf",
            '(' . $this->randomElement($mobileDevices) . ' ' . $this->numberBetween(7, 8) . '_' . $this->numberBetween(0, 2) . '_' . $this->numberBetween(1, 2) . ' like Mac OS X; ' . $this->randomElement(static::$lang) . ") AppleWebKit/$saf (KHTML, like Gecko) Version/" . $this->numberBetween(3, 4) . '.0.5 Mobile/8B' . $this->numberBetween(111, 119) . " Safari/6$saf",
        ];

        return 'Mozilla/5.0 ' . $this->randomElement($platforms);
    }

    /**
     * Generate Opera user agent
     *
     * @example 'Opera/8.25 (Windows NT 5.1; en-US) Presto/2.9.188 Version/10.00'
     *
     * @return string
     */
    public function opera()
    {
        $platforms = [
            '(' . $this->linuxPlatformToken() . '; ' . $this->randomElement(static::$lang) . ') Presto/2.' . $this->numberBetween(8, 12) . '.' . $this->numberBetween(160, 355) . ' Version/' . $this->numberBetween(10, 12) . '.00',
            '(' . $this->windowsPlatformToken() . '; ' . $this->randomElement(static::$lang) . ') Presto/2.' . $this->numberBetween(8, 12) . '.' . $this->numberBetween(160, 355) . ' Version/' . $this->numberBetween(10, 12) . '.00',
        ];

        return 'Opera/' . $this->numberBetween(8, 9) . '.' . $this->numberBetween(10, 99) . ' ' . $this->randomElement($platforms);
    }

    /**
     * Generate Internet Explorer user agent
     *
     * @example 'Mozilla/5.0 (compatible; MSIE 7.0; Windows 98; Win 9x 4.90; Trident/3.0)'
     *
     * @return string
     */
    public function internetExplorer()
    {
        return 'Mozilla/5.0 (compatible; MSIE ' . $this->numberBetween(5, 11) . '.0; ' . $this->windowsPlatformToken() . '; Trident/' . $this->numberBetween(3, 5) . '.' . $this->numberBetween(0, 1) . ')';
    }

    /**
     * @return string
     */
    public function windowsPlatformToken()
    {
        return $this->randomElement(static::$windowsPlatformTokens);
    }

    /**
     * @return string
     */
    public function macPlatformToken()
    {
        return 'Macintosh; ' . $this->randomElement(static::$macProcessor) . ' Mac OS X 10_' . $this->numberBetween(5, 8) . '_' . $this->numberBetween(0, 9);
    }

    /**
     * @return string
     */
    public function iosMobileToken()
    {
        $iosVer = $this->numberBetween(13, 15) . '_' . $this->numberBetween(0, 2);

        return 'iPhone; CPU iPhone OS ' . $iosVer . ' like Mac OS X';
    }

    /**
     * @return string
     */
    public function linuxPlatformToken()
    {
        return 'X11; Linux ' . $this->randomElement(static::$linuxProcessor);
    }
}
