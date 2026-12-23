<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\ListForwardSpamResponse500ErrorsItem;
use \TypedArray\TypedCollection;

final class ListForwardSpamResponse500Errors extends TypedCollection
{
    protected ListForwardSpamResponse500ErrorsItem $type;
}
