<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\BounceResponse;
use \TypedArray\TypedCollection;

final class ListSuppressionBouncesResponse200 extends TypedCollection
{
    protected BounceResponse $type;
}
