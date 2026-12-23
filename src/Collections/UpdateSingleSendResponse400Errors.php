<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\UpdateSingleSendResponse400ErrorsItem;
use \TypedArray\TypedCollection;

final class UpdateSingleSendResponse400Errors extends TypedCollection
{
    protected UpdateSingleSendResponse400ErrorsItem $type;
}
