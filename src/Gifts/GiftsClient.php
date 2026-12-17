<?php

namespace Awardspring\Gifts;

use Psr\Http\Client\ClientInterface;
use Awardspring\Core\Client\RawClient;
use Awardspring\Gifts\Requests\ListGiftsRequest;
use Awardspring\Core\Pagination\Pager;
use Awardspring\Types\GiftV1;
use Awardspring\Core\Pagination\CursorPager;
use Awardspring\Types\GiftV1ListResponse;
use Awardspring\Gifts\Requests\CreateGiftV1Request;
use Awardspring\Exceptions\AwardspringException;
use Awardspring\Exceptions\AwardspringApiException;
use Awardspring\Core\Json\JsonApiRequest;
use Awardspring\Environments;
use Awardspring\Core\Client\HttpMethod;
use JsonException;
use Psr\Http\Client\ClientExceptionInterface;
use Awardspring\Gifts\Requests\UpdateGiftV1Request;

class GiftsClient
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
     * Returns one page at a time. Without filters the list covers the whole
     * institution. Narrow it with `donor_id` (a donor's stored ID) to scope to a single donor, `type` to
     * return only gifts or only pledges, and `q` to search the subject and description, the donor's
     * name, organization or email, and the fund's name. `donor_id` takes any donor
     * `GET /api/v1/donors/{id}` returns, an archived one included. Each gift carries `donor_name`, the
     * donor's name: an organization's name, or a person's first and last name.
     *
     *
     * Narrow it to one fund with `fund_id`, the fund's identifier as the funds list and each gift's
     * `fund_id` carry it, not case sensitive: only the gifts and pledges recorded to that fund are listed, never
     * one that merely mentions the fund in its subject or donor, and a fund that is not one of this institution's
     * returns `404 fund_not_found`. Narrow it to dates with `start_date` and `end_date`, each written
     * `yyyy-MM-dd` and read as a day on the institution's own clock, both days included; a day written another
     * way, or an `end_date` before `start_date`, returns `400 validation_failed` naming the parameter.
     * Narrow it to amounts with `min_amount` and `max_amount`, both included; a gift or pledge with no
     * amount is left out, and a `max_amount` below `min_amount` returns `400 validation_failed`.
     *
     *
     * With no `sort`, gifts are listed in the order they were recorded, earliest recorded first.
     * Sort by gift `date` with `sort`: `date_desc` lists the newest gift date first and
     * `date_asc` the oldest first. Gifts that share a date keep the same order from one page
     * to the next: the most recently recorded first for `date_desc`, the earliest recorded first
     * for `date_asc`.
     *
     * `sort`, `donor_id`, `campaign_id`, `fund_id`, `start_date`, `end_date`, `min_amount`,
     * `max_amount`, `custom_field`, `custom_field_value`, `type` and `q` work together. Send the same ones on every
     * page: a cursor sent with a different value for any of them returns
     * `400 invalid_cursor`. `campaign_id` lists only the gifts and pledges recorded to that campaign, and returns
     * `404 campaign_not_found` when it is not one of this institution's campaigns. `include_custom_fields=true` adds `custom_fields` to every gift and pledge: each of the institution's gift
     * custom fields that applies to the record, with the record's answer or no value. `custom_field` with `custom_field_value` lists only
     * the gifts and pledges whose answer to that field matches, ignoring case; a name that is not exactly one gift custom field, or one sent without the
     * other, returns `400 validation_failed` naming the parameter. An unknown `sort` returns `400 validation_failed` with
     * `param` set to `sort`.
     *
     *
     * To keep a copy in sync, send `changed_since`, a time in UTC epoch seconds. The list then holds
     * only the gifts and pledges that changed at or after that time, in the order they changed, oldest
     * change first, by `last_changed_at`. A gift or pledge removed since that time is listed too, at
     * the time it was removed, with only `object`, `id`, `deleted: true` and
     * `removed_at`. A list narrowed by `donor_id` lists that donor's removed gifts and pledges. A
     * removed gift keeps no type, so a list narrowed by `type` leaves removals out: keep one sync
     * without `type` to learn of them. A gift or pledge that moved to another donor, or switched between
     * gift and pledge, is listed the same way in a list narrowed by the `donor_id` or `type` it
     * left, at the time it changed, unless it matches that list again by then; it stays live in every other
     * list, and a list with neither filter never lists it removed. Every page carries `complete_up_to`, the same on every
     * page of one walk; start the next sync from it. A gift may appear in two syncs in a row, but none is
     * missed.
     *
     * `changed_since` works with `donor_id` and `type`. With `sort`, `q`, `campaign_id`, `custom_field`,
     * `fund_id`, `start_date`, `end_date`, `min_amount` or `max_amount` it
     * returns `400 validation_failed` with `param` naming the parameter it cannot be combined
     * with. A time in the future, or anything but a whole number of seconds, returns
     * `400 validation_failed` with `param` set to `changed_since`. A cursor sent with a
     * different `changed_since` returns `400 invalid_cursor`.
     *
     *
     * Assistant capability: `springiq_list_gifts`. Required permission: Donors (applies when called on behalf of a signed-in person).
     *
     * Example:
     * ```php
     * $client->gifts->list(
     *     new ListGiftsRequest([]),
     * );
     * ```
     *
     * @param ListGiftsRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return Pager<GiftV1>
     */
    public function list(ListGiftsRequest $request = new ListGiftsRequest(), ?array $options = null): Pager
    {
        return new CursorPager(
            request: $request,
            getNextPage: fn (ListGiftsRequest $request) => $this->_list($request, $options),
            setCursor: function (ListGiftsRequest $request, ?string $cursor) {
                $request->startingAfter = $cursor;
            },
            /* @phpstan-ignore-next-line */
            getNextCursor: fn (?GiftV1ListResponse $response) => $response?->nextCursor ?? null,
            /* @phpstan-ignore-next-line */
            getItems: fn (?GiftV1ListResponse $response) => $response?->data ?? [],
        );
    }

    /**
     * Gifts may also carry soft credits, which acknowledge someone other than the giver.
     * Send `dry_run` to validate the request without saving it, and an
     * `Idempotency-Key` header so a retry cannot record the same gift twice.
     *
     * Example:
     * ```php
     * $client->gifts->create(
     *     new CreateGiftV1Request([]),
     * );
     * ```
     *
     * @param CreateGiftV1Request $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?GiftV1
     * @throws AwardspringException
     * @throws AwardspringApiException
     */
    public function create(CreateGiftV1Request $request, ?array $options = null): ?GiftV1
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::UnitedStates->value,
                    path: "api/v1/gifts",
                    method: HttpMethod::POST,
                    body: $request,
                ),
                $options,
            );
            $statusCode = $response->getStatusCode();
            if ($statusCode >= 200 && $statusCode < 400) {
                $json = $response->getBody()->getContents();
                if (empty($json)) {
                    return null;
                }
                return GiftV1::fromJson($json);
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

    /**
     * Fetches one gift or pledge by its `id` from the gifts list, with the same fields and values
     * the list returns for it. Returns `404 gift_not_found`, naming `id` in `param`, when
     * no gift or pledge with that ID belongs to this institution, including when the ID belongs to
     * another kind of logged activity such as an email or a meeting.
     *
     * Example:
     * ```php
     * $client->gifts->get(
     *     'id',
     * );
     * ```
     *
     * @param string $id The gift's or pledge's stored ID, as the gifts list returns it in `id`.
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?GiftV1
     * @throws AwardspringException
     * @throws AwardspringApiException
     */
    public function get(string $id, ?array $options = null): ?GiftV1
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::UnitedStates->value,
                    path: "api/v1/gifts/{$id}",
                    method: HttpMethod::GET,
                ),
                $options,
            );
            $statusCode = $response->getStatusCode();
            if ($statusCode >= 200 && $statusCode < 400) {
                $json = $response->getBody()->getContents();
                if (empty($json)) {
                    return null;
                }
                return GiftV1::fromJson($json);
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

    /**
     * Changes a gift's or pledge's amount, gift date, payment type, fund, campaign, subject and description,
     * with the same rules the gift's edit window applies. Send only the fields to change: a field left out
     * keeps its value. Send an empty string to clear `fund_id`, `campaign_id` or
     * `description`; the other fields cannot be cleared.
     *
     *
     * The donor, the record type (`type`), soft credits, `is_completed`,
     * `assigned_to_user_id`, `gift_acknowledgement_sent` and any field not listed in the request
     * body cannot be changed here. A request that sends one, or a value that is refused, returns
     * `400 validation_failed`, and nothing in the request is saved. Each refused field is named in
     * `details`, and in `param` when only one field is refused; a refusal from the gift's own save rules
     * (for example a zero amount, or a closed fund) names no field.
     * On a gift given online, the amount, gift date and payment type cannot be changed; its other fields can.
     * A pledge has no payment type, and `Online` cannot be chosen as a payment type.
     *
     *
     * Returns the gift or pledge as `GET /api/v1/gifts/{id}` returns it after the change. Returns
     * `404 gift_not_found`, naming `id` in `param`, when no gift or pledge with that ID belongs
     * to this institution. Send `dry_run` to check the change and see the result without saving it,
     * and an `Idempotency-Key` header so a retry returns the first answer.
     *
     * Example:
     * ```php
     * $client->gifts->update(
     *     'id',
     *     new UpdateGiftV1Request([]),
     * );
     * ```
     *
     * @param string $id The gift's or pledge's stored ID, as the gifts list returns it in `id`.
     * @param UpdateGiftV1Request $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?GiftV1
     * @throws AwardspringException
     * @throws AwardspringApiException
     */
    public function update(string $id, UpdateGiftV1Request $request = new UpdateGiftV1Request(), ?array $options = null): ?GiftV1
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::UnitedStates->value,
                    path: "api/v1/gifts/{$id}",
                    method: HttpMethod::PATCH,
                    body: $request,
                ),
                $options,
            );
            $statusCode = $response->getStatusCode();
            if ($statusCode >= 200 && $statusCode < 400) {
                $json = $response->getBody()->getContents();
                if (empty($json)) {
                    return null;
                }
                return GiftV1::fromJson($json);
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

    /**
     * Returns one page at a time. Without filters the list covers the whole
     * institution. Narrow it with `donor_id` (a donor's stored ID) to scope to a single donor, `type` to
     * return only gifts or only pledges, and `q` to search the subject and description, the donor's
     * name, organization or email, and the fund's name. `donor_id` takes any donor
     * `GET /api/v1/donors/{id}` returns, an archived one included. Each gift carries `donor_name`, the
     * donor's name: an organization's name, or a person's first and last name.
     *
     *
     * Narrow it to one fund with `fund_id`, the fund's identifier as the funds list and each gift's
     * `fund_id` carry it, not case sensitive: only the gifts and pledges recorded to that fund are listed, never
     * one that merely mentions the fund in its subject or donor, and a fund that is not one of this institution's
     * returns `404 fund_not_found`. Narrow it to dates with `start_date` and `end_date`, each written
     * `yyyy-MM-dd` and read as a day on the institution's own clock, both days included; a day written another
     * way, or an `end_date` before `start_date`, returns `400 validation_failed` naming the parameter.
     * Narrow it to amounts with `min_amount` and `max_amount`, both included; a gift or pledge with no
     * amount is left out, and a `max_amount` below `min_amount` returns `400 validation_failed`.
     *
     *
     * With no `sort`, gifts are listed in the order they were recorded, earliest recorded first.
     * Sort by gift `date` with `sort`: `date_desc` lists the newest gift date first and
     * `date_asc` the oldest first. Gifts that share a date keep the same order from one page
     * to the next: the most recently recorded first for `date_desc`, the earliest recorded first
     * for `date_asc`.
     *
     * `sort`, `donor_id`, `campaign_id`, `fund_id`, `start_date`, `end_date`, `min_amount`,
     * `max_amount`, `custom_field`, `custom_field_value`, `type` and `q` work together. Send the same ones on every
     * page: a cursor sent with a different value for any of them returns
     * `400 invalid_cursor`. `campaign_id` lists only the gifts and pledges recorded to that campaign, and returns
     * `404 campaign_not_found` when it is not one of this institution's campaigns. `include_custom_fields=true` adds `custom_fields` to every gift and pledge: each of the institution's gift
     * custom fields that applies to the record, with the record's answer or no value. `custom_field` with `custom_field_value` lists only
     * the gifts and pledges whose answer to that field matches, ignoring case; a name that is not exactly one gift custom field, or one sent without the
     * other, returns `400 validation_failed` naming the parameter. An unknown `sort` returns `400 validation_failed` with
     * `param` set to `sort`.
     *
     *
     * To keep a copy in sync, send `changed_since`, a time in UTC epoch seconds. The list then holds
     * only the gifts and pledges that changed at or after that time, in the order they changed, oldest
     * change first, by `last_changed_at`. A gift or pledge removed since that time is listed too, at
     * the time it was removed, with only `object`, `id`, `deleted: true` and
     * `removed_at`. A list narrowed by `donor_id` lists that donor's removed gifts and pledges. A
     * removed gift keeps no type, so a list narrowed by `type` leaves removals out: keep one sync
     * without `type` to learn of them. A gift or pledge that moved to another donor, or switched between
     * gift and pledge, is listed the same way in a list narrowed by the `donor_id` or `type` it
     * left, at the time it changed, unless it matches that list again by then; it stays live in every other
     * list, and a list with neither filter never lists it removed. Every page carries `complete_up_to`, the same on every
     * page of one walk; start the next sync from it. A gift may appear in two syncs in a row, but none is
     * missed.
     *
     * `changed_since` works with `donor_id` and `type`. With `sort`, `q`, `campaign_id`, `custom_field`,
     * `fund_id`, `start_date`, `end_date`, `min_amount` or `max_amount` it
     * returns `400 validation_failed` with `param` naming the parameter it cannot be combined
     * with. A time in the future, or anything but a whole number of seconds, returns
     * `400 validation_failed` with `param` set to `changed_since`. A cursor sent with a
     * different `changed_since` returns `400 invalid_cursor`.
     *
     *
     * Assistant capability: `springiq_list_gifts`. Required permission: Donors (applies when called on behalf of a signed-in person).
     *
     * @param ListGiftsRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?GiftV1ListResponse
     * @throws AwardspringException
     * @throws AwardspringApiException
     */
    private function _list(ListGiftsRequest $request = new ListGiftsRequest(), ?array $options = null): ?GiftV1ListResponse
    {
        $options = array_merge($this->options, $options ?? []);
        $query = [];
        if ($request->donorId != null) {
            $query['donor_id'] = $request->donorId;
        }
        if ($request->campaignId != null) {
            $query['campaign_id'] = $request->campaignId;
        }
        if ($request->fundId != null) {
            $query['fund_id'] = $request->fundId;
        }
        if ($request->startDate != null) {
            $query['start_date'] = $request->startDate;
        }
        if ($request->endDate != null) {
            $query['end_date'] = $request->endDate;
        }
        if ($request->minAmount != null) {
            $query['min_amount'] = $request->minAmount;
        }
        if ($request->maxAmount != null) {
            $query['max_amount'] = $request->maxAmount;
        }
        if ($request->includeCustomFields != null) {
            $query['include_custom_fields'] = $request->includeCustomFields;
        }
        if ($request->customField != null) {
            $query['custom_field'] = $request->customField;
        }
        if ($request->customFieldValue != null) {
            $query['custom_field_value'] = $request->customFieldValue;
        }
        if ($request->type != null) {
            $query['type'] = $request->type;
        }
        if ($request->q != null) {
            $query['q'] = $request->q;
        }
        if ($request->sort != null) {
            $query['sort'] = $request->sort;
        }
        if ($request->changedSince != null) {
            $query['changed_since'] = $request->changedSince;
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
                    path: "api/v1/gifts",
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
                return GiftV1ListResponse::fromJson($json);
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
