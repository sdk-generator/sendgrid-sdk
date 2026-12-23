<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\ListApiKeyResponse500ErrorsItem;
use \TypedArray\TypedCollection;

final class ListApiKeyResponse500Errors extends TypedCollection
{
    protected ListApiKeyResponse500ErrorsItem $type;
}
