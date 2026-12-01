<?php

namespace Awardspring\Types;

use Awardspring\Core\Json\JsonSerializableType;
use Awardspring\Core\Json\JsonProperty;

/**
 * One student import the institution started through the API. Carries `"object": "student_import"`.
 * It is the body of the `202` that accepts a file and of every read of the import.
 */
class StudentImportV1 extends JsonSerializableType
{
    /**
     * Stripe-style resource discriminator. Stable, snake_case string naming the resource type.
     * Serialized first so it reads as the leading field of every V1 resource body.
     *
     * @var ?string $object
     */
    #[JsonProperty('object')]
    public ?string $object;

    /**
     * @var ?string $id The import's stored ID. Use it to read the import and to list its problems.
     */
    #[JsonProperty('id')]
    public ?string $id;

    /**
     * `queued` (waiting to start), `running`, `finished` or `failed`. A `failed` import
     *             stopped as a whole, and `failure_reason` says why. A `finished` import can still have rows that
     *             did not import; list them with `GET /api/v1/student-import-problems`.
     *
     * @var ?string $status
     */
    #[JsonProperty('status')]
    public ?string $status;

    /**
     * @var ?int $startedAt When the import was accepted, as UTC epoch seconds.
     */
    #[JsonProperty('started_at')]
    public ?int $startedAt;

    /**
     * @var ?int $finishedAt When the import finished or failed, as UTC epoch seconds. Null while it is queued or running.
     */
    #[JsonProperty('finished_at')]
    public ?int $finishedAt;

    /**
     * How many seconds to wait before reading the import again. Present while the import is `queued` or
     * `running`; null once it has finished or failed.
     *
     * @var ?int $suggestedWaitSeconds
     */
    #[JsonProperty('suggested_wait_seconds')]
    public ?int $suggestedWaitSeconds;

    /**
     * @var ?int $created Students added. While the import runs this is the count so far, as the Import page shows it.
     */
    #[JsonProperty('created')]
    public ?int $created;

    /**
     * @var ?int $updated Students updated.
     */
    #[JsonProperty('updated')]
    public ?int $updated;

    /**
     * @var ?int $didNotImport Rows that did not import, for any reason. It is the sum of `email_conflicts`, `other` and `missing_answer_choices` while the import runs.
     */
    #[JsonProperty('did_not_import')]
    public ?int $didNotImport;

    /**
     * @var ?int $emailConflicts Rows whose email belongs to an existing account that has no student ID.
     */
    #[JsonProperty('email_conflicts')]
    public ?int $emailConflicts;

    /**
     * @var ?int $other Rows that did not import for any reason other than an email conflict or a missing answer choice.
     */
    #[JsonProperty('other')]
    public ?int $other;

    /**
     * @var ?int $missingAnswerChoices Rows that did not import because an answer is not one of its question's choices.
     */
    #[JsonProperty('missing_answer_choices')]
    public ?int $missingAnswerChoices;

    /**
     * @var ?int $archivedMatches Rows that did not import because they matched an archived account. A part of `other`.
     */
    #[JsonProperty('archived_matches')]
    public ?int $archivedMatches;

    /**
     * @var ?int $studentRolesAdded Rows that added the Student role to an existing account.
     */
    #[JsonProperty('student_roles_added')]
    public ?int $studentRolesAdded;

    /**
     * @var ?int $followedMerges Rows that matched a merged account and updated the account it was merged into.
     */
    #[JsonProperty('followed_merges')]
    public ?int $followedMerges;

    /**
     * True when the rows that did not import were counted but their details have since been removed, because a
     * newer import started (only the latest import keeps its problem rows). When true, an empty or short list from
     * `GET /api/v1/student-import-problems` for this import does not mean there were no problems: read the
     * counts above instead. False otherwise, including while the import is queued or running.
     *
     * @var ?bool $detailsCleared
     */
    #[JsonProperty('details_cleared')]
    public ?bool $detailsCleared;

    /**
     * @var ?string $failureReason Why a `failed` import failed, in words written for the institution's administrator. Null otherwise.
     */
    #[JsonProperty('failure_reason')]
    public ?string $failureReason;

    /**
     * @param array{
     *   object?: ?string,
     *   id?: ?string,
     *   status?: ?string,
     *   startedAt?: ?int,
     *   finishedAt?: ?int,
     *   suggestedWaitSeconds?: ?int,
     *   created?: ?int,
     *   updated?: ?int,
     *   didNotImport?: ?int,
     *   emailConflicts?: ?int,
     *   other?: ?int,
     *   missingAnswerChoices?: ?int,
     *   archivedMatches?: ?int,
     *   studentRolesAdded?: ?int,
     *   followedMerges?: ?int,
     *   detailsCleared?: ?bool,
     *   failureReason?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->object = $values['object'] ?? null;
        $this->id = $values['id'] ?? null;
        $this->status = $values['status'] ?? null;
        $this->startedAt = $values['startedAt'] ?? null;
        $this->finishedAt = $values['finishedAt'] ?? null;
        $this->suggestedWaitSeconds = $values['suggestedWaitSeconds'] ?? null;
        $this->created = $values['created'] ?? null;
        $this->updated = $values['updated'] ?? null;
        $this->didNotImport = $values['didNotImport'] ?? null;
        $this->emailConflicts = $values['emailConflicts'] ?? null;
        $this->other = $values['other'] ?? null;
        $this->missingAnswerChoices = $values['missingAnswerChoices'] ?? null;
        $this->archivedMatches = $values['archivedMatches'] ?? null;
        $this->studentRolesAdded = $values['studentRolesAdded'] ?? null;
        $this->followedMerges = $values['followedMerges'] ?? null;
        $this->detailsCleared = $values['detailsCleared'] ?? null;
        $this->failureReason = $values['failureReason'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
