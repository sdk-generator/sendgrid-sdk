<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Marketing\Integrations\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\IntegrationArray;

final class Response200 extends DTO
{
    public IntegrationArray $result;
}
