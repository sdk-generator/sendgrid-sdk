<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\V3\Contactdb\Exports\Post\Response500\Errors\Item;
use \TypedArray\TypedCollection;

final class ExportRecipientResponse500Errors extends TypedCollection
{
    protected Item $type;
}
