<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\RecipientsError;
use \TypedArray\TypedCollection;

final class GetExportRecipientResponse400Errors extends TypedCollection
{
    protected RecipientsError $type;
}
