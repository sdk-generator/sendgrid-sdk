<?php

declare(strict_types=1);

namespace SendGridSDK\V3\SendIps\Ips\ByIp;

final class SubusersBatchDelete extends \SendGridSDK\TwilioSendGridV3APISDK
{
    /** POST /v3/send_ips/ips/{ip}/subusers:batchDelete [operationId: DeleteSubUsersFromIp] */
    /**
     * Delete a Batch of Subusers from an IP
     *
     * This operation removes a batch of Subusers from a specified IP address.
     */
    public static function post(string $ip, \SendGridSDK\DTOs\V3\SendIps\Ips\ByIp\SubusersBatchDelete\Post|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value): void
    {
        self::client()->resource(\SendGridSDK\Resources\V3\SendIps\Ips\ByIp\SubusersBatchDelete::class)->post($ip, $body);
    }
}
