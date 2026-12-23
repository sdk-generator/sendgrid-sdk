<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\DeleteSingleSendsResponse404ErrorsItem;
use \TypedArray\TypedCollection;

final class DeleteSingleSendsResponse404Errors extends TypedCollection
{
    protected DeleteSingleSendsResponse404ErrorsItem $type;
}
