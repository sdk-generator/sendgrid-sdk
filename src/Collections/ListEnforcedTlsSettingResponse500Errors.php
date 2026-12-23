<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\V3\User\Settings\EnforcedTls\Get\Response500\Errors\Item;
use \TypedArray\TypedCollection;

final class ListEnforcedTlsSettingResponse500Errors extends TypedCollection
{
    protected Item $type;
}
