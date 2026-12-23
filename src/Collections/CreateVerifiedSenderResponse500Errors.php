<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\CreateVerifiedSenderResponse500ErrorsItem;
use \TypedArray\TypedCollection;

final class CreateVerifiedSenderResponse500Errors extends TypedCollection
{
    protected CreateVerifiedSenderResponse500ErrorsItem $type;
}
