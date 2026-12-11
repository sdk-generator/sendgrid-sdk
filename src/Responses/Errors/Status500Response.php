<?php

declare(strict_types=1);

namespace SendGridSDK\Responses\Errors;

final class Status500Response extends \SDKGenerator\Runtime\DTO
{
    public \SendGridSDK\Collections\Responses\Errors\Status500\ErrorsItemResponseArray $errors;
}
