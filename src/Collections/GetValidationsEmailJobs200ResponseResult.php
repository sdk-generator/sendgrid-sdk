<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\GetValidationsEmailJobs200Response\Result\Item;
use \TypedArray\TypedCollection;

final class GetValidationsEmailJobs200ResponseResult extends TypedCollection
{
    protected Item $type;
}
