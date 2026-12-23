<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\ExportRecipientResponse500ErrorsItem;
use \TypedArray\TypedCollection;

final class ExportRecipientResponse500Errors extends TypedCollection
{
    protected ExportRecipientResponse500ErrorsItem $type;
}
