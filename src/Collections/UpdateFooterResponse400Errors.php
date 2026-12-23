<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\UpdateFooterResponse400ErrorsItem;
use \TypedArray\TypedCollection;

final class UpdateFooterResponse400Errors extends TypedCollection
{
    protected UpdateFooterResponse400ErrorsItem $type;
}
