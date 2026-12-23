<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\VerifiedSenderResponse;
use \TypedArray\TypedCollection;

final class ListVerifiedSenderResponse200Results extends TypedCollection
{
    protected VerifiedSenderResponse $type;
}
