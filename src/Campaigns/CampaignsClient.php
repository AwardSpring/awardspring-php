<?php

namespace Awardspring\Campaigns;

use Psr\Http\Client\ClientInterface;
use Awardspring\Core\Client\RawClient;
use Awardspring\Campaigns\Requests\ListCampaignsRequest;
use Awardspring\Core\Pagination\Pager;
use Awardspring\Types\CampaignListItemV1;
use Awardspring\Core\Pagination\CursorPager;
use Awardspring\Types\CampaignListItemV1ListResponse;
use Awardspring\Exceptions\AwardspringException;
use Awardspring\Exceptions\AwardspringApiException;
use Awardspring\Core\Json\JsonApiRequest;
use Awardspring\Environments;
use Awardspring\Core\Client\HttpMethod;
use JsonException;
use Psr\Http\Client\ClientExceptionInterface;

class CampaignsClient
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
     * Returns the campaigns belonging to the institution your API key is issued for, archived ones included
     * (`is_active` is false), in the standard list envelope (`object: "list"`, `has_more`,
     * `next_cursor`, `previous_cursor`, `data`). Page forward by passing the returned
     * `next_cursor` as `starting_after`. Filter with `?q=` (case-insensitive substring match on
     * the campaign name).
     *
     * Assistant capability: `springiq_list_campaigns`. Required permission: Donors (applies when called on behalf of a signed-in person).
     *
     * Example:
     * ```php
     * $client->campaigns->list(
     *     new ListCampaignsRequest([]),
     * );
     * ```
     *
     * @param ListCampaignsRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return Pager<CampaignListItemV1>
     */
    public function list(ListCampaignsRequest $request = new ListCampaignsRequest(), ?array $options = null): Pager
    {
        return new CursorPager(
            request: $request,
            getNextPage: fn (ListCampaignsRequest $request) => $this->_list($request, $options),
            setCursor: function (ListCampaignsRequest $request, ?string $cursor) {
                $request->startingAfter = $cursor;
            },
            /* @phpstan-ignore-next-line */
            getNextCursor: fn (?CampaignListItemV1ListResponse $response) => $response?->nextCursor ?? null,
            /* @phpstan-ignore-next-line */
            getItems: fn (?CampaignListItemV1ListResponse $response) => $response?->data ?? [],
        );
    }

    /**
     * Returns the campaigns belonging to the institution your API key is issued for, archived ones included
     * (`is_active` is false), in the standard list envelope (`object: "list"`, `has_more`,
     * `next_cursor`, `previous_cursor`, `data`). Page forward by passing the returned
     * `next_cursor` as `starting_after`. Filter with `?q=` (case-insensitive substring match on
     * the campaign name).
     *
     * Assistant capability: `springiq_list_campaigns`. Required permission: Donors (applies when called on behalf of a signed-in person).
     *
     * @param ListCampaignsRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?CampaignListItemV1ListResponse
     * @throws AwardspringException
     * @throws AwardspringApiException
     */
    private function _list(ListCampaignsRequest $request = new ListCampaignsRequest(), ?array $options = null): ?CampaignListItemV1ListResponse
    {
        $options = array_merge($this->options, $options ?? []);
        $query = [];
        if ($request->q != null) {
            $query['q'] = $request->q;
        }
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
                    path: "api/v1/campaigns",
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
                return CampaignListItemV1ListResponse::fromJson($json);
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
