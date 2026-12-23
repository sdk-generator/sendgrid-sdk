<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\ListVerifiedSenderResponse500ErrorsItem;
use \TypedArray\TypedCollection;

final class ListVerifiedSenderResponse500Errors extends TypedCollection
{
    protected ListVerifiedSenderResponse500ErrorsItem $type;
}
