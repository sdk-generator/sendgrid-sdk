<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\GetAsmSuppressionResponse200SuppressionsItem;
use \TypedArray\TypedCollection;

final class GetAsmSuppressionResponse200Suppressions extends TypedCollection
{
    protected GetAsmSuppressionResponse200SuppressionsItem $type;
}
