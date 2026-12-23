<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\ListForwardSpamResponse400ErrorsItem;
use \TypedArray\TypedCollection;

final class ListForwardSpamResponse400Errors extends TypedCollection
{
    protected ListForwardSpamResponse400ErrorsItem $type;
}
