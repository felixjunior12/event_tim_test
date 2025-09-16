<?php

declare(strict_types=1);

namespace App\Transformer;

use App\Model\UserData;
use App\Model\TransformedUserData;

interface TransformerInterface
{
    public function transform(UserData $userData): ?TransformedUserData;
}
