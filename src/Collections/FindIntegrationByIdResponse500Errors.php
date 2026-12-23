<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\InternalError;
use \TypedArray\TypedCollection;

final class FindIntegrationByIdResponse500Errors extends TypedCollection
{
    protected InternalError $type;
}
