<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\CreateIpPoolResponse401ErrorsItem;
use \TypedArray\TypedCollection;

final class CreateIpPoolResponse401Errors extends TypedCollection
{
    protected CreateIpPoolResponse401ErrorsItem $type;
}
