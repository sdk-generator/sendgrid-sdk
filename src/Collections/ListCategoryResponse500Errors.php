<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\ListCategoryResponse500ErrorsItem;
use \TypedArray\TypedCollection;

final class ListCategoryResponse500Errors extends TypedCollection
{
    protected ListCategoryResponse500ErrorsItem $type;
}
