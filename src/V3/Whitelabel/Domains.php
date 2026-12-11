<?php

declare(strict_types=1);

namespace SendGridSDK\V3\Whitelabel;

final class Domains extends \SendGridSDK\TwilioSendGridV3APISDK
{
    /** GET /v3/whitelabel/domains [operationId: ListAuthenticatedDomain] */
    /**
     * List all authenticated domains
     *
     * **This endpoint allows you to retrieve a paginated list of all domains you have authenticated.**
     *
     * You can use the `limit` query parameter to set the page size. If your list contains more items than the page size permits, you can make multiple requests. Use the `offset` query parameter to control the position in the list from which to start retrieving additional items.
     */
    public static function get(?\SendGridSDK\Params\Query\V3\Whitelabel\Domains\Get $query = null, ?\SendGridSDK\Headers\V3\Whitelabel\Domains\Get $headers = null): \SendGridSDK\Collections\Responses\V3\Whitelabel\Domains\Get\WhitelabelDomainsResponseArray
    {
        return self::client()->resource(\SendGridSDK\Resources\V3\Whitelabel\Domains::class)->get($query, $headers);
    }

    /** POST /v3/whitelabel/domains [operationId: AuthenticateDomain] */
    /**
     * Authenticate a domain
     *
     * **This endpoint allows you to authenticate a domain.**
     *
     * If you are authenticating a domain for a subuser, you have two options:
     * 1. Use the "username" parameter. This allows you to authenticate a domain on behalf of your subuser. This means the subuser is able to see and modify the authenticated domain.
     * 2. Use the Association workflow (see Associate Domain section). This allows you to authenticate a domain created by the parent to a subuser. This means the subuser will default to the assigned domain, but will not be able to see or modify that authenticated domain. However, if the subuser authenticates their own domain it will overwrite the assigned domain.
     */
    public static function post(\SendGridSDK\DTOs\V3\Whitelabel\Domains\Post|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value, ?\SendGridSDK\Headers\V3\Whitelabel\Domains\Post $headers = null): \SendGridSDK\DTOs\AuthenticatedDomain
    {
        return self::client()->resource(\SendGridSDK\Resources\V3\Whitelabel\Domains::class)->post($body, $headers);
    }

    /** DELETE /v3/whitelabel/domains/{domain_id} [operationId: DeleteAuthenticatedDomain] */
    /**
     * Delete an authenticated domain.
     *
     * **This endpoint allows you to delete an authenticated domain.**
     */
    public static function deleteByDomainId(string $domain_id, ?\SendGridSDK\Headers\V3\Whitelabel\Domains\ByDomainId\Delete $headers = null): void
    {
        self::client()->resource(\SendGridSDK\Resources\V3\Whitelabel\Domains::class)->deleteByDomainId($domain_id, $headers);
    }

    /** GET /v3/whitelabel/domains/{domain_id} [operationId: GetAuthenticatedDomain] */
    /**
     * Retrieve an authenticated domain
     *
     * **This endpoint allows you to retrieve a specific authenticated domain.**
     */
    public static function getByDomainId(string $domain_id, ?\SendGridSDK\Headers\V3\Whitelabel\Domains\ByDomainId\Get $headers = null): \SendGridSDK\DTOs\AuthenticatedDomain
    {
        return self::client()->resource(\SendGridSDK\Resources\V3\Whitelabel\Domains::class)->getByDomainId($domain_id, $headers);
    }

    /** PATCH /v3/whitelabel/domains/{domain_id} [operationId: UpdateAuthenticatedDomain] */
    /**
     * Update an authenticated domain
     *
     * **This endpoint allows you to update the settings for an authenticated domain.**
     */
    public static function patchByDomainId(string $domain_id, \SendGridSDK\DTOs\V3\Whitelabel\Domains\ByDomainId\Patch|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value, ?\SendGridSDK\Headers\V3\Whitelabel\Domains\ByDomainId\Patch $headers = null): \SendGridSDK\Collections\Responses\V3\Whitelabel\Domains\ByDomainId\Patch\DomainsByDomainIdResponseArray
    {
        return self::client()->resource(\SendGridSDK\Resources\V3\Whitelabel\Domains::class)->patchByDomainId($domain_id, $body, $headers);
    }
}
