<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\V3\MailSettings\Get\Response403\Errors\Item;
use \TypedArray\TypedCollection;

final class ListMailSettingResponse403Errors extends TypedCollection
{
    protected Item $type;
}
