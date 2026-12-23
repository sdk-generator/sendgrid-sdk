<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\GetExportRecipientResponse500ErrorsItem;
use \TypedArray\TypedCollection;

final class GetExportRecipientResponse500Errors extends TypedCollection
{
    protected GetExportRecipientResponse500ErrorsItem $type;
}
