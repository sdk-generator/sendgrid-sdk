<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\MailTo;
use \TypedArray\TypedCollection;

final class SendMailBodyPersonalizationsItemBcc extends TypedCollection
{
    protected MailTo $type;
}
