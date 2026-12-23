<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\V3\Contactdb\Exports\ById\Get\Response500\Errors\Item;
use \TypedArray\TypedCollection;

final class GetExportRecipientResponse500Errors extends TypedCollection
{
    protected Item $type;
}
