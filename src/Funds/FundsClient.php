<?php

namespace Awardspring\Funds;

use Psr\Http\Client\ClientInterface;
use Awardspring\Core\Client\RawClient;
use Awardspring\Funds\Requests\ListFundsRequest;
use Awardspring\Core\Pagination\Pager;
use Awardspring\Types\FundListItemV1;
use Awardspring\Core\Pagination\CursorPager;
use Awardspring\Types\FundListItemV1ListResponse;
use Awardspring\Exceptions\AwardspringException;
use Awardspring\Exceptions\AwardspringApiException;
use Awardspring\Core\Json\JsonApiRequest;
use Awardspring\Environments;
use Awardspring\Core\Client\HttpMethod;
use JsonException;
use Psr\Http\Client\ClientExceptionInterface;

class FundsClient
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
     * Returns the funds belonging to the institution your API key is issued for, in the standard list envelope
     * (`object: "list"`, `has_more`, `next_cursor`, `previous_cursor`,
     * `data`). Page forward by passing the returned `next_cursor` as
     * `starting_after`. Filter with `?q=` (case-insensitive substring match on the
     * fund name).
     *
     * Each fund carries `id` (its stored ID) and `name`. The `fund_id` field is
     * deprecated: it holds the same value as `name` and will be removed 90 days after the
     * release that introduced `name`. Read `name` instead.
     *
     * Assistant capability: `springiq_list_funds`. Required permission: Funds (applies when called on behalf of a signed-in person).
     *
     * Example:
     * ```php
     * $client->funds->list(
     *     new ListFundsRequest([]),
     * );
     * ```
     *
     * @param ListFundsRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return Pager<FundListItemV1>
     */
    public function list(ListFundsRequest $request = new ListFundsRequest(), ?array $options = null): Pager
    {
        return new CursorPager(
            request: $request,
            getNextPage: fn (ListFundsRequest $request) => $this->_list($request, $options),
            setCursor: function (ListFundsRequest $request, ?string $cursor) {
                $request->startingAfter = $cursor;
            },
            /* @phpstan-ignore-next-line */
            getNextCursor: fn (?FundListItemV1ListResponse $response) => $response?->nextCursor ?? null,
            /* @phpstan-ignore-next-line */
            getItems: fn (?FundListItemV1ListResponse $response) => $response?->data ?? [],
        );
    }

    /**
     * Returns the funds belonging to the institution your API key is issued for, in the standard list envelope
     * (`object: "list"`, `has_more`, `next_cursor`, `previous_cursor`,
     * `data`). Page forward by passing the returned `next_cursor` as
     * `starting_after`. Filter with `?q=` (case-insensitive substring match on the
     * fund name).
     *
     * Each fund carries `id` (its stored ID) and `name`. The `fund_id` field is
     * deprecated: it holds the same value as `name` and will be removed 90 days after the
     * release that introduced `name`. Read `name` instead.
     *
     * Assistant capability: `springiq_list_funds`. Required permission: Funds (applies when called on behalf of a signed-in person).
     *
     * @param ListFundsRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?FundListItemV1ListResponse
     * @throws AwardspringException
     * @throws AwardspringApiException
     */
    private function _list(ListFundsRequest $request = new ListFundsRequest(), ?array $options = null): ?FundListItemV1ListResponse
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
                    path: "api/v1/funds",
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
                return FundListItemV1ListResponse::fromJson($json);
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
