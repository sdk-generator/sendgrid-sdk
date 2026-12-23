<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\DeleteSingleSendsResponse500ErrorsItem;
use \TypedArray\TypedCollection;

final class DeleteSingleSendsResponse500Errors extends TypedCollection
{
    protected DeleteSingleSendsResponse500ErrorsItem $type;
}
