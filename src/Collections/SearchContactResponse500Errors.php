<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\SearchContactResponse500ErrorsItem;
use \TypedArray\TypedCollection;

final class SearchContactResponse500Errors extends TypedCollection
{
    protected SearchContactResponse500ErrorsItem $type;
}
