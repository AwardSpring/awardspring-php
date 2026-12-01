<?php

namespace Awardspring\Awards;

use Psr\Http\Client\ClientInterface;
use Awardspring\Core\Client\RawClient;
use Awardspring\Awards\Requests\ListAwardsRequest;
use Awardspring\Core\Pagination\Pager;
use Awardspring\Types\AwardV1;
use Awardspring\Core\Pagination\CursorPager;
use Awardspring\Types\AwardV1ListResponse;
use Awardspring\Exceptions\AwardspringException;
use Awardspring\Exceptions\AwardspringApiException;
use Awardspring\Core\Json\JsonApiRequest;
use Awardspring\Environments;
use Awardspring\Core\Client\HttpMethod;
use JsonException;
use Psr\Http\Client\ClientExceptionInterface;

class AwardsClient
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
     * Returns one page at a time. Each row names the awarded scholarship and its award cycle,
     * and carries the awarded amount and decision date. Without filters the list covers the
     * whole institution; narrow it with `user_id` (a student's `id` from the
     * Students endpoints) to scope to a single student. Returns `404 student_not_found`,
     * naming `user_id` in `param`, when the `user_id` is not a student at this institution.
     *
     * Assistant capability: `springiq_list_student_awards`. Required permission: Users (applies when called on behalf of a signed-in person). Required permission without `user_id`: Scholarships (applies when called on behalf of a signed-in person).
     *
     * Example:
     * ```php
     * $client->awards->list(
     *     new ListAwardsRequest([]),
     * );
     * ```
     *
     * @param ListAwardsRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return Pager<AwardV1>
     */
    public function list(ListAwardsRequest $request = new ListAwardsRequest(), ?array $options = null): Pager
    {
        return new CursorPager(
            request: $request,
            getNextPage: fn (ListAwardsRequest $request) => $this->_list($request, $options),
            setCursor: function (ListAwardsRequest $request, ?string $cursor) {
                $request->startingAfter = $cursor;
            },
            /* @phpstan-ignore-next-line */
            getNextCursor: fn (?AwardV1ListResponse $response) => $response?->nextCursor ?? null,
            /* @phpstan-ignore-next-line */
            getItems: fn (?AwardV1ListResponse $response) => $response?->data ?? [],
        );
    }

    /**
     * Returns one page at a time. Each row names the awarded scholarship and its award cycle,
     * and carries the awarded amount and decision date. Without filters the list covers the
     * whole institution; narrow it with `user_id` (a student's `id` from the
     * Students endpoints) to scope to a single student. Returns `404 student_not_found`,
     * naming `user_id` in `param`, when the `user_id` is not a student at this institution.
     *
     * Assistant capability: `springiq_list_student_awards`. Required permission: Users (applies when called on behalf of a signed-in person). Required permission without `user_id`: Scholarships (applies when called on behalf of a signed-in person).
     *
     * @param ListAwardsRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?AwardV1ListResponse
     * @throws AwardspringException
     * @throws AwardspringApiException
     */
    private function _list(ListAwardsRequest $request = new ListAwardsRequest(), ?array $options = null): ?AwardV1ListResponse
    {
        $options = array_merge($this->options, $options ?? []);
        $query = [];
        if ($request->userId != null) {
            $query['user_id'] = $request->userId;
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
                    path: "api/v1/awards",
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
                return AwardV1ListResponse::fromJson($json);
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
