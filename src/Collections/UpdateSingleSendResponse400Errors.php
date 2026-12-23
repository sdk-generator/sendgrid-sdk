<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\V3\Marketing\Singlesends\ById\Patch\Response400\Errors\Item;
use \TypedArray\TypedCollection;

final class UpdateSingleSendResponse400Errors extends TypedCollection
{
    protected Item $type;
}
