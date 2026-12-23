<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\DeleteContactResponse500ErrorsItem;
use \TypedArray\TypedCollection;

final class DeleteContactResponse500Errors extends TypedCollection
{
    protected DeleteContactResponse500ErrorsItem $type;
}
