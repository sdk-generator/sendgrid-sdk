<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\User\Webhooks\Event\Settings\Post;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\V3\User\Webhooks\Event\Settings\Post\Response400\Errors;

final class Response400 extends DTO
{
    public Errors $errors;
}
