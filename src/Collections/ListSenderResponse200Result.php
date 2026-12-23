<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\SenderId;
use \TypedArray\TypedCollection;

final class ListSenderResponse200Result extends TypedCollection
{
    protected SenderId $type;
}
