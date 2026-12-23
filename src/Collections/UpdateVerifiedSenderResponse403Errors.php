<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\UpdateVerifiedSenderResponse403ErrorsItem;
use \TypedArray\TypedCollection;

final class UpdateVerifiedSenderResponse403Errors extends TypedCollection
{
    protected UpdateVerifiedSenderResponse403ErrorsItem $type;
}
