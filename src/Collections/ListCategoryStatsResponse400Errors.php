<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\ListCategoryStatsResponse400ErrorsItem;
use \TypedArray\TypedCollection;

final class ListCategoryStatsResponse400Errors extends TypedCollection
{
    protected ListCategoryStatsResponse400ErrorsItem $type;
}
