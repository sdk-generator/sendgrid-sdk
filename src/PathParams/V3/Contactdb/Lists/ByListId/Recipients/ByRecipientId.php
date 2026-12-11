<?php

declare(strict_types=1);

namespace SendGridSDK\PathParams\V3\Contactdb\Lists\ByListId\Recipients;

final class ByRecipientId extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'list_id',
        'recipient_id',
    ];

    public int $list_id;
    public string $recipient_id;

    public function __construct(int $list_id, string $recipient_id)
    {
        $this->list_id = $list_id;
        $this->recipient_id = $recipient_id;
        $this->validateLevel('request');
    }
}
