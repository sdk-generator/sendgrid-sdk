<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\SsoCertificateBody;
use \TypedArray\TypedCollection;

final class ListSsoIntegrationCertificateResponse200 extends TypedCollection
{
    protected SsoCertificateBody $type;
}
