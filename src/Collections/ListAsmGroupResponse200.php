<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\SuppressionGroup;
use \TypedArray\TypedCollection;

final class ListAsmGroupResponse200 extends TypedCollection
{
    protected SuppressionGroup $type;
}
