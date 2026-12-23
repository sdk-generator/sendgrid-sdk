<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\UpdateSenderResponse400ErrorsItem;
use \TypedArray\TypedCollection;

final class UpdateSenderResponse400Errors extends TypedCollection
{
    protected UpdateSenderResponse400ErrorsItem $type;
}
