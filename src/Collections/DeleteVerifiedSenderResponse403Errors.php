<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\DeleteVerifiedSenderResponse403ErrorsItem;
use \TypedArray\TypedCollection;

final class DeleteVerifiedSenderResponse403Errors extends TypedCollection
{
    protected DeleteVerifiedSenderResponse403ErrorsItem $type;
}
