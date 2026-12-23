<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\MailTo;
use \TypedArray\TypedCollection;

final class SendMailBodyPersonalizationsItemCc extends TypedCollection
{
    protected MailTo $type;
}
