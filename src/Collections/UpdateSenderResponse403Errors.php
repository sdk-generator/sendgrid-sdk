<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\UpdateSenderResponse403ErrorsItem;
use \TypedArray\TypedCollection;

final class UpdateSenderResponse403Errors extends TypedCollection
{
    protected UpdateSenderResponse403ErrorsItem $type;
}
