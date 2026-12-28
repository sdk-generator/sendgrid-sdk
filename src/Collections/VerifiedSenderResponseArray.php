<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\VerifiedSenderResponse;
use \TypedArray\TypedCollection;

final class VerifiedSenderResponseArray extends TypedCollection
{
    protected VerifiedSenderResponse $type;
}
