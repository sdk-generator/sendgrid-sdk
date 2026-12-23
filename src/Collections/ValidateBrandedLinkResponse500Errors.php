<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\V3\Whitelabel\Links\ById\Validate\Post\Response500\Errors\Item;
use \TypedArray\TypedCollection;

final class ValidateBrandedLinkResponse500Errors extends TypedCollection
{
    protected Item $type;
}
