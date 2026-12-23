<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\VerifySenderTokenResponse500ErrorsItem;
use \TypedArray\TypedCollection;

final class VerifySenderTokenResponse500Errors extends TypedCollection
{
    protected VerifySenderTokenResponse500ErrorsItem $type;
}
