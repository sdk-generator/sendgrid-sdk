<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\GetValidationsEmailJobs200ResponseResultItem;
use \TypedArray\TypedCollection;

final class GetValidationsEmailJobs200ResponseResult extends TypedCollection
{
    protected GetValidationsEmailJobs200ResponseResultItem $type;
}
