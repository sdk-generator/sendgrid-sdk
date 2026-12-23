<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\UpdateTemplateResponse400ErrorsItem;
use \TypedArray\TypedCollection;

final class UpdateTemplateResponse400Errors extends TypedCollection
{
    protected UpdateTemplateResponse400ErrorsItem $type;
}
