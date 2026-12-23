<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\RecipientsDataErasureErrorV1;
use \TypedArray\TypedCollection;

final class EraseRecipientEmailDataResponse500Errors extends TypedCollection
{
    protected RecipientsDataErasureErrorV1 $type;
}
