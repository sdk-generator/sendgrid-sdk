<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\UpdateVerifiedSenderResponse500ErrorsItem;
use \TypedArray\TypedCollection;

final class UpdateVerifiedSenderResponse500Errors extends TypedCollection
{
    protected UpdateVerifiedSenderResponse500ErrorsItem $type;
}
