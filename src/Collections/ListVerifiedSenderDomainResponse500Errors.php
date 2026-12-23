<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\ListVerifiedSenderDomainResponse500ErrorsItem;
use \TypedArray\TypedCollection;

final class ListVerifiedSenderDomainResponse500Errors extends TypedCollection
{
    protected ListVerifiedSenderDomainResponse500ErrorsItem $type;
}
