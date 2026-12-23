<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\UpdateVerifiedSenderResponse400ErrorsItem;
use \TypedArray\TypedCollection;

final class UpdateVerifiedSenderResponse400Errors extends TypedCollection
{
    protected UpdateVerifiedSenderResponse400ErrorsItem $type;
}
