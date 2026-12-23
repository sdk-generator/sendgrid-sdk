<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\SendMailBodyContentItem;
use \TypedArray\TypedCollection;

final class SendMailBodyContent extends TypedCollection
{
    protected SendMailBodyContentItem $type;
}
