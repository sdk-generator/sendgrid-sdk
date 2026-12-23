<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\UpdateForwardSpamResponse400ErrorsItem;
use \TypedArray\TypedCollection;

final class UpdateForwardSpamResponse400Errors extends TypedCollection
{
    protected UpdateForwardSpamResponse400ErrorsItem $type;
}
