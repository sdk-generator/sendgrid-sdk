<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\ContactdbCustomFieldId2xx;
use \TypedArray\TypedCollection;

final class ListCustomFieldResponse200CustomFields extends TypedCollection
{
    protected ContactdbCustomFieldId2xx $type;
}
