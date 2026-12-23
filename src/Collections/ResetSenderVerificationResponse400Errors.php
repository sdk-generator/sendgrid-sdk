<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\ResetSenderVerificationResponse400ErrorsItem;
use \TypedArray\TypedCollection;

final class ResetSenderVerificationResponse400Errors extends TypedCollection
{
    protected ResetSenderVerificationResponse400ErrorsItem $type;
}
