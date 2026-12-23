<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\SendMailBodyPersonalizationsItem;
use \TypedArray\TypedCollection;

final class SendMailBodyPersonalizations extends TypedCollection
{
    protected SendMailBodyPersonalizationsItem $type;
}
