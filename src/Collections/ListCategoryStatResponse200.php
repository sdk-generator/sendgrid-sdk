<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\CategoryStats;
use \TypedArray\TypedCollection;

final class ListCategoryStatResponse200 extends TypedCollection
{
    protected CategoryStats $type;
}
