<?php
declare(strict_types=1);

namespace SendGridSDK\Api;

use \UnexpectedValueException;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\SendGridSDK;
use \SendGridSDK\DTO\{
    EmailValidationErrorResponse, GetValidationsEmailJobs200Response, GetValidationsEmailJobsJobId200Response,
    ListEmailJobForVerificationBody, PutValidationsEmailJobs200Response
};

final class V3ValidationsEmailJobsApi extends SendGridSDK
{
    public static function get(
        ?Connector $connector = null,
        string|int|null $server = null,
    ): GetValidationsEmailJobs200Response {
        /** @var GetValidationsEmailJobs200Response $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/validations/email/jobs',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => GetValidationsEmailJobs200Response::class, 404 => EmailValidationErrorResponse::class, 500 => EmailValidationErrorResponse::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function put(
        ListEmailJobForVerificationBody|null $body = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): PutValidationsEmailJobs200Response {
        /** @var PutValidationsEmailJobs200Response $result */
        $result = self::call(
            method: Methods::PUT,
            uri: '/v3/validations/email/jobs',
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => PutValidationsEmailJobs200Response::class, 400 => EmailValidationErrorResponse::class, 500 => EmailValidationErrorResponse::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByJobId(
        string $job_id,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): GetValidationsEmailJobsJobId200Response {
        /** @var GetValidationsEmailJobsJobId200Response $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/validations/email/jobs/{job_id}',
            path: new UriParams(['job_id' => $job_id]),
            requirements: [
                [
                    'BearerAuth' => [],
                ],
            ],
            responses: [200 => GetValidationsEmailJobsJobId200Response::class, 404 => EmailValidationErrorResponse::class, 500 => EmailValidationErrorResponse::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
