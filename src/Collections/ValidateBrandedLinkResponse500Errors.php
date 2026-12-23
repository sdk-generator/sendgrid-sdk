<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\ValidateBrandedLinkResponse500ErrorsItem;
use \TypedArray\TypedCollection;

final class ValidateBrandedLinkResponse500Errors extends TypedCollection
{
    protected ValidateBrandedLinkResponse500ErrorsItem $type;
}
