<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\SearchSingleSendResponse404ErrorsItem;
use \TypedArray\TypedCollection;

final class SearchSingleSendResponse404Errors extends TypedCollection
{
    protected SearchSingleSendResponse404ErrorsItem $type;
}
