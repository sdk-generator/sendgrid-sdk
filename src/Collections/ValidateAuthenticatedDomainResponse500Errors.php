<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\ValidateAuthenticatedDomainResponse500ErrorsItem;
use \TypedArray\TypedCollection;

final class ValidateAuthenticatedDomainResponse500Errors extends TypedCollection
{
    protected ValidateAuthenticatedDomainResponse500ErrorsItem $type;
}
