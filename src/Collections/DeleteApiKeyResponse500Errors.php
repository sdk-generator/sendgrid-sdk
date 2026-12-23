<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\DeleteApiKeyResponse500ErrorsItem;
use \TypedArray\TypedCollection;

final class DeleteApiKeyResponse500Errors extends TypedCollection
{
    protected DeleteApiKeyResponse500ErrorsItem $type;
}
