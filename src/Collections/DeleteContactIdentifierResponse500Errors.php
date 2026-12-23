<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\DeleteContactIdentifierResponse500ErrorsItem;
use \TypedArray\TypedCollection;

final class DeleteContactIdentifierResponse500Errors extends TypedCollection
{
    protected DeleteContactIdentifierResponse500ErrorsItem $type;
}
