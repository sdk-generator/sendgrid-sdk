<?php

declare(strict_types=1);

namespace SendGridSDK\Responses\Errors;

final class Status429Response extends \SDKGenerator\Runtime\DTO
{
    public \SendGridSDK\Collections\Responses\Errors\Status429\ErrorsItemResponseArray $errors;
}
