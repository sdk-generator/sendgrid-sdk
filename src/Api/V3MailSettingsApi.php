<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTO\{
    ListMailSettingResponse200, ListMailSettingResponse400, ListMailSettingResponse401, ListMailSettingResponse403,
    ListMailSettingResponse404, ListMailSettingResponse500
};
use \SendGridSDK\Headers\OnBehalfOfHeaders08248966;
use \SendGridSDK\Query\LimitOffsetQuery;

final class V3MailSettingsApi extends SendGridSDK
{
    public static function get(
        ?LimitOffsetQuery $query = null,
        OnBehalfOfHeaders08248966 $headers = new OnBehalfOfHeaders08248966(),
        ?Connector $connector = null,
        string|int|null $server = null,
    ): ListMailSettingResponse200 {
        /** @var ListMailSettingResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/mail_settings',
            query: $query,
            headers: $headers,
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => ListMailSettingResponse200::class, 400 => ListMailSettingResponse400::class, 401 => ListMailSettingResponse401::class, 403 => ListMailSettingResponse403::class, 404 => ListMailSettingResponse404::class, 500 => ListMailSettingResponse500::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
