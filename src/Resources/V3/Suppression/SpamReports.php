<?php

declare(strict_types=1);

namespace SendGridSDK\Resources\V3\Suppression;

final class SpamReports extends \SendGridSDK\Client
{
    private const array DELETE = [
        'method' => 'DELETE',
        'path' => '/v3/suppression/spam_reports',
        'security' => [
            [
                'BearerAuth' => [],
            ],
        ],
        'success' => [
            204,
        ],
        'requestBody' => [
            'type' => '\\SendGridSDK\\DTOs\\V3\\Suppression\\SpamReports\\Delete',
            'nullable' => false,
            'required' => false,
            'rules' => [],
        ],
    ];

    /**
     * Delete spam reports
     *
     * **This endpoint allows you to delete your spam reports.**
     *
     * Deleting a spam report will remove the suppression, meaning email will once again be sent to the previously suppressed address. This should be avoided unless a recipient indicates they wish to receive email from you again. You can use our [bypass filters](https://sendgrid.com/docs/ui/sending-email/index-suppressions/#bypass-suppressions) to deliver messages to otherwise suppressed addresses when exceptions are required.
     *
     * There are two options for deleting spam reports:
     *
     * 1. You can delete all spam reports by setting the `delete_all` field to `true` in the request body.
     * 2. You can delete a list of select spam reports by specifying the email addresses in the `emails` array of the request body.
     */
    public function delete(\SendGridSDK\DTOs\V3\Suppression\SpamReports\Delete|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value, ?\SendGridSDK\Headers\V3\Suppression\SpamReports\Delete $headers = null): void
    {
        $this->executeInputs(self::operation(self::DELETE), body: $body, headers: $headers);
        return;
    }

    private const array GET = [
        'method' => 'GET',
        'path' => '/v3/suppression/spam_reports',
        'security' => [
            [
                'BearerAuth' => [],
            ],
        ],
        'responseType' => '\\SendGridSDK\\Collections\\Responses\\V3\\Suppression\\SpamReports\\Get\\SuppressionSpamReportsResponseArray',
    ];

    /**
     * Retrieve all spam reports
     *
     * **This endpoint allows you to retrieve a paginated list of all spam reports.**
     *
     * You can use the `limit` query parameter to set the page size. If your list contains more items than the page size permits, you can make multiple requests. Use the `offset` query parameter to control the position in the list from which to start retrieving additional items.
     */
    public function get(?\SendGridSDK\Params\Query\V3\Suppression\SpamReports\Get $query = null, ?\SendGridSDK\Headers\V3\Suppression\SpamReports\Get $headers = null): \SendGridSDK\Collections\Responses\V3\Suppression\SpamReports\Get\SuppressionSpamReportsResponseArray
    {
        /** @var \SendGridSDK\Collections\Responses\V3\Suppression\SpamReports\Get\SuppressionSpamReportsResponseArray $result */
        $result = $this->executeInputs(self::operation(self::GET), query: $query, headers: $headers);
        return $result;
    }

    private const array DELETE_BY_EMAIL = [
        'method' => 'DELETE',
        'path' => '/v3/suppression/spam_reports/{email}',
        'security' => [
            [
                'BearerAuth' => [],
            ],
        ],
        'success' => [
            204,
        ],
    ];

    /**
     * Delete a specific spam report
     *
     * **This endpoint allows you to delete a specific spam report by email address.**
     *
     * Deleting a spam report will remove the suppression, meaning email will once again be sent to the previously suppressed address. This should be avoided unless a recipient indicates they wish to receive email from you again. You can use our [bypass filters](https://sendgrid.com/docs/ui/sending-email/index-suppressions/#bypass-suppressions) to deliver messages to otherwise suppressed addresses when exceptions are required.
     */
    public function deleteByEmail(string $email, ?\SendGridSDK\Headers\V3\Suppression\SpamReports\ByEmail\Delete $headers = null): void
    {
        $this->executeInputs(self::operation(self::DELETE_BY_EMAIL), path: ['email' => $email], headers: $headers);
        return;
    }

    private const array GET_BY_EMAIL = [
        'method' => 'GET',
        'path' => '/v3/suppression/spam_reports/{email}',
        'security' => [
            [
                'BearerAuth' => [],
            ],
        ],
        'responseType' => '\\SendGridSDK\\Collections\\Responses\\V3\\Suppression\\SpamReports\\ByEmail\\Get\\SpamReportsByEmailResponseArray',
    ];

    /**
     * Retrieve a specific spam report
     *
     * **This endpoint allows you to retrieve a specific spam report by email address.**
     */
    public function getByEmail(string $email, ?\SendGridSDK\Headers\V3\Suppression\SpamReports\ByEmail\Get $headers = null): \SendGridSDK\Collections\Responses\V3\Suppression\SpamReports\ByEmail\Get\SpamReportsByEmailResponseArray
    {
        /** @var \SendGridSDK\Collections\Responses\V3\Suppression\SpamReports\ByEmail\Get\SpamReportsByEmailResponseArray $result */
        $result = $this->executeInputs(self::operation(self::GET_BY_EMAIL), path: ['email' => $email], headers: $headers);
        return $result;
    }
}
