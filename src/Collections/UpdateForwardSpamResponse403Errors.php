<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\V3\MailSettings\ForwardSpam\Patch\Response403\Errors\Item;
use \TypedArray\TypedCollection;

final class UpdateForwardSpamResponse403Errors extends TypedCollection
{
    protected Item $type;
}
