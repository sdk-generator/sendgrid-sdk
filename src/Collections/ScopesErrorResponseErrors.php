<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\ScopesErrorResponseErrorsItem;
use \TypedArray\TypedCollection;

final class ScopesErrorResponseErrors extends TypedCollection
{
    protected ScopesErrorResponseErrorsItem $type;
}
