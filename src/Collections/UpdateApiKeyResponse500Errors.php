<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\UpdateApiKeyResponse500ErrorsItem;
use \TypedArray\TypedCollection;

final class UpdateApiKeyResponse500Errors extends TypedCollection
{
    protected UpdateApiKeyResponse500ErrorsItem $type;
}
