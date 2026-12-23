<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\ReverseDnsUsersItem;
use \TypedArray\TypedCollection;

final class ReverseDnsUsers extends TypedCollection
{
    protected ReverseDnsUsersItem $type;
}
