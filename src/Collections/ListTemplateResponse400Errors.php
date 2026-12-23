<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\ListTemplateResponse400ErrorsItem;
use \TypedArray\TypedCollection;

final class ListTemplateResponse400Errors extends TypedCollection
{
    protected ListTemplateResponse400ErrorsItem $type;
}
