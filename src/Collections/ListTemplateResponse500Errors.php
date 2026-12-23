<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\ListTemplateResponse500ErrorsItem;
use \TypedArray\TypedCollection;

final class ListTemplateResponse500Errors extends TypedCollection
{
    protected ListTemplateResponse500ErrorsItem $type;
}
