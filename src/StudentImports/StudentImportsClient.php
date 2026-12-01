<?php

namespace Awardspring\StudentImports;

use Psr\Http\Client\ClientInterface;
use Awardspring\Core\Client\RawClient;
use Awardspring\StudentImports\Requests\CreateStudentImportsRequest;
use Awardspring\Types\StudentImportV1;
use Awardspring\Exceptions\AwardspringException;
use Awardspring\Exceptions\AwardspringApiException;
use Awardspring\Core\Multipart\MultipartFormData;
use Awardspring\Core\Multipart\MultipartApiRequest;
use Awardspring\Environments;
use Awardspring\Core\Client\HttpMethod;
use JsonException;
use Psr\Http\Client\ClientExceptionInterface;
use Awardspring\Core\Json\JsonApiRequest;
use Awardspring\StudentImports\Requests\ListProblemsStudentImportsRequest;
use Awardspring\Core\Pagination\Pager;
use Awardspring\Types\StudentImportProblemV1;
use Awardspring\Core\Pagination\CursorPager;
use Awardspring\Types\StudentImportProblemV1ListResponse;

class StudentImportsClient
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
     * Send the file as a multipart form with one field, `file`, holding a `.csv`. The import uses the
     * column mapping your institution saved on the Import page, so the file's header row must match it: a column
     * the mapping expects but the file lacks, or a column the file has that the mapping does not know, is turned
     * down at once with `400 validation_failed` naming each column, and nothing is stored. A column the mapping
     * marks as ignored may be left out of the file, and is not turned down when it is present.
     *
     *
     * The answer is `202` with a `student_import` as soon as the file is accepted; the import runs in the
     * background. Read it with `GET /api/v1/student-imports/{importId}` and wait at least its
     * `suggested_wait_seconds` between reads. The Import page lists the import as started by API.
     *
     *
     * An empty file, a file that is not a `.csv` and a file that cannot be read are turned down with
     * `400 validation_failed` saying which. A file over the size limit is turned down with `413`, and the
     * message states the limit. If an import is already running for your institution the answer is
     * `409 student_import_in_progress` and no second import starts.
     *
     *
     * Send an `Idempotency-Key` header so a retry returns the first import instead of starting another. Send
     * `dry_run` to run every check without storing or starting anything; the answer then has a null `id`.
     *
     * Example:
     * ```php
     * $client->studentImports->create(
     *     new CreateStudentImportsRequest([
     *         'file' => File::createFromString("example_file", "example_file"),
     *     ]),
     * );
     * ```
     *
     * @param CreateStudentImportsRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     * } $options
     * @return ?StudentImportV1
     * @throws AwardspringException
     * @throws AwardspringApiException
     */
    public function create(CreateStudentImportsRequest $request = new CreateStudentImportsRequest(), ?array $options = null): ?StudentImportV1
    {
        $options = array_merge($this->options, $options ?? []);
        $body = new MultipartFormData();
        if ($request->file != null) {
            $body->addPart($request->file->toMultipartFormDataPart('file'));
        }
        try {
            $response = $this->client->sendRequest(
                new MultipartApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::UnitedStates->value,
                    path: "api/v1/student-imports",
                    method: HttpMethod::POST,
                    body: $body,
                ),
                $options,
            );
            $statusCode = $response->getStatusCode();
            if ($statusCode >= 200 && $statusCode < 400) {
                $json = $response->getBody()->getContents();
                if (empty($json)) {
                    return null;
                }
                return StudentImportV1::fromJson($json);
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
     * Returns the import's status and the same counts the Import page shows. While it is `queued` or
     * `running` the answer carries `suggested_wait_seconds`, how long to wait before reading it again.
     * Once it is `finished` or `failed` it carries `finished_at`. Only an import started through the
     * API can be read; any other ID, including another institution's, returns `404 student_import_not_found`.
     *
     * Example:
     * ```php
     * $client->studentImports->get(
     *     'importId',
     * );
     * ```
     *
     * @param string $importId
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?StudentImportV1
     * @throws AwardspringException
     * @throws AwardspringApiException
     */
    public function get(string $importId, ?array $options = null): ?StudentImportV1
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::UnitedStates->value,
                    path: "api/v1/student-imports/{$importId}",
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
                return StudentImportV1::fromJson($json);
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
     * Returns the rows of the import's file that did not import, a page at a time in the standard list envelope,
     * with the same wording the Import page and its download show. `import_id` is required. A row that failed
     * because its email belongs to an existing account with no student ID is `email_conflict`; any other is `other`,
     * including a row whose email belongs to an account that has a different student ID. When the
     * whole import failed, its reason is the import's `failure_reason`. Send the same `import_id` on every
     * page: it is recorded in the cursor. An ID that names no import of yours returns
     * `404 student_import_not_found`.
     *
     * Example:
     * ```php
     * $client->studentImports->listProblems(
     *     new ListProblemsStudentImportsRequest([]),
     * );
     * ```
     *
     * @param ListProblemsStudentImportsRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return Pager<StudentImportProblemV1>
     */
    public function listProblems(ListProblemsStudentImportsRequest $request = new ListProblemsStudentImportsRequest(), ?array $options = null): Pager
    {
        return new CursorPager(
            request: $request,
            getNextPage: fn (ListProblemsStudentImportsRequest $request) => $this->_listProblems($request, $options),
            setCursor: function (ListProblemsStudentImportsRequest $request, ?string $cursor) {
                $request->startingAfter = $cursor;
            },
            /* @phpstan-ignore-next-line */
            getNextCursor: fn (?StudentImportProblemV1ListResponse $response) => $response?->nextCursor ?? null,
            /* @phpstan-ignore-next-line */
            getItems: fn (?StudentImportProblemV1ListResponse $response) => $response?->data ?? [],
        );
    }

    /**
     * Returns the rows of the import's file that did not import, a page at a time in the standard list envelope,
     * with the same wording the Import page and its download show. `import_id` is required. A row that failed
     * because its email belongs to an existing account with no student ID is `email_conflict`; any other is `other`,
     * including a row whose email belongs to an account that has a different student ID. When the
     * whole import failed, its reason is the import's `failure_reason`. Send the same `import_id` on every
     * page: it is recorded in the cursor. An ID that names no import of yours returns
     * `404 student_import_not_found`.
     *
     * @param ListProblemsStudentImportsRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?StudentImportProblemV1ListResponse
     * @throws AwardspringException
     * @throws AwardspringApiException
     */
    private function _listProblems(ListProblemsStudentImportsRequest $request = new ListProblemsStudentImportsRequest(), ?array $options = null): ?StudentImportProblemV1ListResponse
    {
        $options = array_merge($this->options, $options ?? []);
        $query = [];
        if ($request->importId != null) {
            $query['import_id'] = $request->importId;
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
                    path: "api/v1/student-import-problems",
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
                return StudentImportProblemV1ListResponse::fromJson($json);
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
