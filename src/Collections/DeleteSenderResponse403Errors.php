<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\DeleteSenderResponse403ErrorsItem;
use \TypedArray\TypedCollection;

final class DeleteSenderResponse403Errors extends TypedCollection
{
    protected DeleteSenderResponse403ErrorsItem $type;
}
