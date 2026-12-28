<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\SsoIntegration;
use \TypedArray\TypedCollection;

final class SsoIntegrationArray extends TypedCollection
{
    protected SsoIntegration $type;
}
