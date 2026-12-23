<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\RecipientsDataErasureErrorV1;
use \TypedArray\TypedCollection;

final class EraseRecipientEmailDataResponse403Errors extends TypedCollection
{
    protected RecipientsDataErasureErrorV1 $type;
}
