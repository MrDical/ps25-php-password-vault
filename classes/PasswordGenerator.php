<?php

declare(strict_types=1);

class PasswordGenerator
{
    private const LOWERCASE = 'abcdefghijklmnopqrstuvwxyz';
    private const UPPERCASE = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
    private const NUMBERS   = '0123456789';
    private const SPECIALS  = '!@#$%^&*()-_=+[]{};:,.?';

    public function __construct(
        public int $length = 12,
        public int $lowercase = 3,
        public int $uppercase = 3,
        public int $numbers = 3,
        public int $specials = 3
    ) {
    }

    public function generate(): string
    {
        $requiredTotal = $this->lowercase + $this->uppercase + $this->numbers + $this->specials;

        if ($this->length < 4) {
            throw new InvalidArgumentException('Slaptažodžio ilgis turi būti bent 4 simboliai.');
        }

        if ($requiredTotal > $this->length) {
            throw new InvalidArgumentException('Simbolių kategorijų suma negali viršyti bendro ilgio.');
        }

        $pools = [
            [max(0, $this->lowercase), self::LOWERCASE],
            [max(0, $this->uppercase), self::UPPERCASE],
            [max(0, $this->numbers),   self::NUMBERS],
            [max(0, $this->specials),  self::SPECIALS],
        ];

        $chars = [];
        $combinedPool = '';

        foreach ($pools as [$count, $alphabet]) {
            $combinedPool .= $alphabet;
            for ($i = 0; $i < $count; $i++) {
                $chars[] = $alphabet[random_int(0, strlen($alphabet) - 1)];
            }
        }

        if ($combinedPool === '') {
            $combinedPool = self::LOWERCASE . self::UPPERCASE . self::NUMBERS . self::SPECIALS;
        }

        while (count($chars) < $this->length) {
            $chars[] = $combinedPool[random_int(0, strlen($combinedPool) - 1)];
        }

        for ($i = count($chars) - 1; $i > 0; $i--) {
            $j = random_int(0, $i);
            [$chars[$i], $chars[$j]] = [$chars[$j], $chars[$i]];
        }

        return implode('', $chars);
    }
}