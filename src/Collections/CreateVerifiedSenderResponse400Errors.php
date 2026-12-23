<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\CreateVerifiedSenderResponse400ErrorsItem;
use \TypedArray\TypedCollection;

final class CreateVerifiedSenderResponse400Errors extends TypedCollection
{
    protected CreateVerifiedSenderResponse400ErrorsItem $type;
}
