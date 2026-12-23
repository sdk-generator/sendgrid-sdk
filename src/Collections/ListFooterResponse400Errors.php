<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\V3\MailSettings\Footer\Get\Response400\Errors\Item;
use \TypedArray\TypedCollection;

final class ListFooterResponse400Errors extends TypedCollection
{
    protected Item $type;
}
