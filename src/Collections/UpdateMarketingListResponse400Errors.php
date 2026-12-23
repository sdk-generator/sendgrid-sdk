<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\McListsError;
use \TypedArray\TypedCollection;

final class UpdateMarketingListResponse400Errors extends TypedCollection
{
    protected McListsError $type;
}
