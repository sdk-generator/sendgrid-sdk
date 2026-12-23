<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\BounceResponse;
use \TypedArray\TypedCollection;

final class ListSuppressionBouncesResponse200 extends TypedCollection
{
    protected BounceResponse $type;
}
