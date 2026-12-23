<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\ListForwardSpamResponse403ErrorsItem;
use \TypedArray\TypedCollection;

final class ListForwardSpamResponse403Errors extends TypedCollection
{
    protected ListForwardSpamResponse403ErrorsItem $type;
}
