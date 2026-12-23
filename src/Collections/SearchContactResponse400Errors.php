<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\SearchContactResponse400ErrorsItem;
use \TypedArray\TypedCollection;

final class SearchContactResponse400Errors extends TypedCollection
{
    protected SearchContactResponse400ErrorsItem $type;
}
