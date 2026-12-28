<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\User\Webhooks\Event\Settings\Signed\ById\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\V3\User\Webhooks\Event\Settings\Signed\ById\Get\Response404\Errors;

final class Response404 extends DTO
{
    public Errors $errors;
}
