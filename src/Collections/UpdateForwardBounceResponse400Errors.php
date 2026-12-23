<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\UpdateForwardBounceResponse400ErrorsItem;
use \TypedArray\TypedCollection;

final class UpdateForwardBounceResponse400Errors extends TypedCollection
{
    protected UpdateForwardBounceResponse400ErrorsItem $type;
}
