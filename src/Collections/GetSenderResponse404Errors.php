<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\GetSenderResponse404ErrorsItem;
use \TypedArray\TypedCollection;

final class GetSenderResponse404Errors extends TypedCollection
{
    protected GetSenderResponse404ErrorsItem $type;
}
