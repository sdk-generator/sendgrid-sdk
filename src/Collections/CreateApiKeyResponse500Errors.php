<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\CreateApiKeyResponse500ErrorsItem;
use \TypedArray\TypedCollection;

final class CreateApiKeyResponse500Errors extends TypedCollection
{
    protected CreateApiKeyResponse500ErrorsItem $type;
}
