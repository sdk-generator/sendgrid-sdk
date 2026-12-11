<?php

declare(strict_types=1);

namespace SendGridSDK\Responses\Errors;

final class Status400Response extends \SDKGenerator\Runtime\DTO
{
    public \SendGridSDK\Collections\Responses\Errors\Status400\ErrorsItemResponseArray $errors;
}
