<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \TypedArray\TypedCollection;

final class NullableStrings extends TypedCollection
{
    protected ?string $type;
}
