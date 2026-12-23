<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\ContactdbList2xx;
use \TypedArray\TypedCollection;

final class ListContactDbListResponse200Lists extends TypedCollection
{
    protected ContactdbList2xx $type;
}
