<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\ContactdbList2xx;
use \TypedArray\TypedCollection;

final class GetRecipientListResponse200Lists extends TypedCollection
{
    protected ContactdbList2xx $type;
}
