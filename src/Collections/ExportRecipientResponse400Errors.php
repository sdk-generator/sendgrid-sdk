<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\RecipientsError;
use \TypedArray\TypedCollection;

final class ExportRecipientResponse400Errors extends TypedCollection
{
    protected RecipientsError $type;
}
