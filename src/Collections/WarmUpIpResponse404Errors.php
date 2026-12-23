<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\WarmUpIpResponse404ErrorsItem;
use \TypedArray\TypedCollection;

final class WarmUpIpResponse404Errors extends TypedCollection
{
    protected WarmUpIpResponse404ErrorsItem $type;
}
