<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\Forbidden;
use \TypedArray\TypedCollection;

final class FindIntegrationByIdResponse403Errors extends TypedCollection
{
    protected Forbidden $type;
}
