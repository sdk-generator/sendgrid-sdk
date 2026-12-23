<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;

final class DeleteScheduledSingleSendResponse404ErrorsItem extends DTO
{
    public string $error_id;

    public string $field;

    public string $message;
}
