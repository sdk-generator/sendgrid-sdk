<?php

declare(strict_types=1);

namespace SendGridSDK\Responses\Errors;

final class Status404Response extends \SDKGenerator\Runtime\DTO
{
    public \SendGridSDK\Collections\Responses\Errors\Status404\ErrorsItemResponseArray $errors;
}
