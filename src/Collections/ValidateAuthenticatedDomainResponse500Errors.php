<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\V3\Whitelabel\Domains\ById\Validate\Post\Response500\Errors\Item;
use \TypedArray\TypedCollection;

final class ValidateAuthenticatedDomainResponse500Errors extends TypedCollection
{
    protected Item $type;
}
