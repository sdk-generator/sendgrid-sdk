<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\V3\MailSettings\Template\Patch\Response401\Errors\Item;
use \TypedArray\TypedCollection;

final class UpdateTemplateResponse401Errors extends TypedCollection
{
    protected Item $type;
}
