<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\V3\Mail\Send\Post\Attachments\Item;
use \TypedArray\TypedCollection;

final class SendMailBodyAttachments extends TypedCollection
{
    protected Item $type;
}
