<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\ListForwardSpamResponse401ErrorsItem;
use \TypedArray\TypedCollection;

final class ListForwardSpamResponse401Errors extends TypedCollection
{
    protected ListForwardSpamResponse401ErrorsItem $type;
}
