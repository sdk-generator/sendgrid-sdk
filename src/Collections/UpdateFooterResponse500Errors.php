<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\V3\MailSettings\Footer\Patch\Response500\Errors\Item;
use \TypedArray\TypedCollection;

final class UpdateFooterResponse500Errors extends TypedCollection
{
    protected Item $type;
}
