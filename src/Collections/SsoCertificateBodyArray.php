<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\SsoCertificateBody;
use \TypedArray\TypedCollection;

final class SsoCertificateBodyArray extends TypedCollection
{
    protected SsoCertificateBody $type;
}
