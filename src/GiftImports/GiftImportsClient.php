<?php

namespace Awardspring\GiftImports;

use Psr\Http\Client\ClientInterface;
use Awardspring\Core\Client\RawClient;
use Awardspring\GiftImports\Requests\ListGiftImportsRequest;
use Awardspring\Core\Pagination\Pager;
use Awardspring\Types\GiftImportV1;
use Awardspring\Core\Pagination\CursorPager;
use Awardspring\Types\GiftImportV1ListResponse;
use Awardspring\Exceptions\AwardspringException;
use Awardspring\Exceptions\AwardspringApiException;
use Awardspring\Core\Json\JsonApiRequest;
use Awardspring\Environments;
use Awardspring\Core\Client\HttpMethod;
use JsonException;
use Psr\Http\Client\ClientExceptionInterface;

class GiftImportsClient
{
    /**
     * @var array{
     *   baseUrl?: string,
     *   client?: ClientInterface,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     * } $options @phpstan-ignore-next-line Property is used in endpoint methods via HttpEndpointGenerator
     */
    private array $options;

    /**
     * @var RawClient $client
     */
    private RawClient $client;

    /**
     * @param RawClient $client
     * @param ?array{
     *   baseUrl?: string,
     *   client?: ClientInterface,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     * } $options
     */
    public function __construct(
        RawClient $client,
        ?array $options = null,
    ) {
        $this->client = $client;
        $this->options = $options ?? [];
    }

    /**
     * Returns one page at a time, the most recent import first. Each import has its `id`, when it was run
     * (`created_at`, UTC epoch seconds), who ran it (`ran_by_name`), how many gifts it created
     * (`gifts_created`) and how many of those already count as acknowledged
     * (`gifts_acknowledged`): the gift, or another line of the same payment, has an acknowledgement sent or recorded. Pledges the import created are not counted, and a gift that was deleted is not.
     *
     *
     * Only imports run after gifts began recording the import that created them are listed: the gifts an older
     * import created carry no link to it, so that import does not appear. An import that is still running is not
     * listed until it finishes.
     *
     *
     * Assistant capability: `springiq_list_gift_imports`. Required permission: Donors (applies when called on behalf of a signed-in person).
     *
     * Example:
     * ```php
     * $client->giftImports->list(
     *     new ListGiftImportsRequest([]),
     * );
     * ```
     *
     * @param ListGiftImportsRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return Pager<GiftImportV1>
     */
    public function list(ListGiftImportsRequest $request = new ListGiftImportsRequest(), ?array $options = null): Pager
    {
        return new CursorPager(
            request: $request,
            getNextPage: fn (ListGiftImportsRequest $request) => $this->_list($request, $options),
            setCursor: function (ListGiftImportsRequest $request, ?string $cursor) {
                $request->startingAfter = $cursor;
            },
            /* @phpstan-ignore-next-line */
            getNextCursor: fn (?GiftImportV1ListResponse $response) => $response?->nextCursor ?? null,
            /* @phpstan-ignore-next-line */
            getItems: fn (?GiftImportV1ListResponse $response) => $response?->data ?? [],
        );
    }

    /**
     * Returns one page at a time, the most recent import first. Each import has its `id`, when it was run
     * (`created_at`, UTC epoch seconds), who ran it (`ran_by_name`), how many gifts it created
     * (`gifts_created`) and how many of those already count as acknowledged
     * (`gifts_acknowledged`): the gift, or another line of the same payment, has an acknowledgement sent or recorded. Pledges the import created are not counted, and a gift that was deleted is not.
     *
     *
     * Only imports run after gifts began recording the import that created them are listed: the gifts an older
     * import created carry no link to it, so that import does not appear. An import that is still running is not
     * listed until it finishes.
     *
     *
     * Assistant capability: `springiq_list_gift_imports`. Required permission: Donors (applies when called on behalf of a signed-in person).
     *
     * @param ListGiftImportsRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?GiftImportV1ListResponse
     * @throws AwardspringException
     * @throws AwardspringApiException
     */
    private function _list(ListGiftImportsRequest $request = new ListGiftImportsRequest(), ?array $options = null): ?GiftImportV1ListResponse
    {
        $options = array_merge($this->options, $options ?? []);
        $query = [];
        if ($request->limit != null) {
            $query['limit'] = $request->limit;
        }
        if ($request->startingAfter != null) {
            $query['starting_after'] = $request->startingAfter;
        }
        if ($request->endingBefore != null) {
            $query['ending_before'] = $request->endingBefore;
        }
        if ($request->include != null) {
            $query['include'] = $request->include;
        }
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::UnitedStates->value,
                    path: "api/v1/gift-imports",
                    method: HttpMethod::GET,
                    query: $query,
                ),
                $options,
            );
            $statusCode = $response->getStatusCode();
            if ($statusCode >= 200 && $statusCode < 400) {
                $json = $response->getBody()->getContents();
                if (empty($json)) {
                    return null;
                }
                return GiftImportV1ListResponse::fromJson($json);
            }
        } catch (JsonException $e) {
            throw new AwardspringException(message: "Failed to deserialize response: {$e->getMessage()}", previous: $e);
        } catch (ClientExceptionInterface $e) {
            throw new AwardspringException(message: $e->getMessage(), previous: $e);
        }
        throw new AwardspringApiException(
            message: 'API request failed',
            statusCode: $statusCode,
            body: $response->getBody()->getContents(),
        );
    }
}
