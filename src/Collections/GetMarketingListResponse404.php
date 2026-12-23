<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\McListsError;
use \TypedArray\TypedCollection;

final class GetMarketingListResponse404 extends TypedCollection
{
    protected McListsError $type;
}
