<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\DeleteVerifiedSenderResponse500ErrorsItem;
use \TypedArray\TypedCollection;

final class DeleteVerifiedSenderResponse500Errors extends TypedCollection
{
    protected DeleteVerifiedSenderResponse500ErrorsItem $type;
}
