<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\SendMailBodyAttachmentsItem;
use \TypedArray\TypedCollection;

final class SendMailBodyAttachments extends TypedCollection
{
    protected SendMailBodyAttachmentsItem $type;
}
