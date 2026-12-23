<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\MailErrorResponseErrorsItem;
use \TypedArray\TypedCollection;

final class MailErrorResponseErrors extends TypedCollection
{
    protected MailErrorResponseErrorsItem $type;
}
