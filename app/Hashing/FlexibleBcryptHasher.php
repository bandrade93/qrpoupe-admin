<?php

namespace App\Hashing;

use Illuminate\Hashing\BcryptHasher;

class FlexibleBcryptHasher extends BcryptHasher
{
    public function check(string $value, string $hashedValue, array $options = []): bool
    {
        // NestJS/bcrypt usa $2b$, Laravel usa $2y$ — funcionalmente idênticos
        $hashedValue = str_replace('$2b$', '$2y$', $hashedValue);

        return parent::check($value, $hashedValue, $options);
    }
}
