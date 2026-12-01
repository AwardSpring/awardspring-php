<?php

namespace Awardspring\Types;

use Awardspring\Core\Json\JsonSerializableType;
use Awardspring\Core\Json\JsonProperty;

/**
 * One reviewer's progress on one panel of a review group, as the Reviewer Assignment tab counts it.
 */
class ReviewProgressReviewerV1 extends JsonSerializableType
{
    /**
     * @var ?string $id The stored ID of the reviewer's user record.
     */
    #[JsonProperty('id')]
    public ?string $id;

    /**
     * @var ?string $firstName
     */
    #[JsonProperty('first_name')]
    public ?string $firstName;

    /**
     * @var ?string $lastName
     */
    #[JsonProperty('last_name')]
    public ?string $lastName;

    /**
     * @var ?string $email
     */
    #[JsonProperty('email')]
    public ?string $email;

    /**
     * @var ?int $panel The panel the counts are for, `1` or `2`. Null on a review group with one panel.
     */
    #[JsonProperty('panel')]
    public ?int $panel;

    /**
     * @var ?int $reviewsCompleted Reviews the reviewer has finished: the tab's Completed.
     */
    #[JsonProperty('reviews_completed')]
    public ?int $reviewsCompleted;

    /**
     * @var ?int $reviewsAssigned Reviews given to the reviewer, finished or not: the tab's Assigned. 0 for a reviewer with nothing assigned.
     */
    #[JsonProperty('reviews_assigned')]
    public ?int $reviewsAssigned;

    /**
     * @var ?bool $isReadOnly True for a read-only reviewer, who is never given applicants to score.
     */
    #[JsonProperty('is_read_only')]
    public ?bool $isReadOnly;

    /**
     * @var ?bool $isArchived True when the reviewer account was archived after it joined the group.
     */
    #[JsonProperty('is_archived')]
    public ?bool $isArchived;

    /**
     * @param array{
     *   id?: ?string,
     *   firstName?: ?string,
     *   lastName?: ?string,
     *   email?: ?string,
     *   panel?: ?int,
     *   reviewsCompleted?: ?int,
     *   reviewsAssigned?: ?int,
     *   isReadOnly?: ?bool,
     *   isArchived?: ?bool,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->id = $values['id'] ?? null;
        $this->firstName = $values['firstName'] ?? null;
        $this->lastName = $values['lastName'] ?? null;
        $this->email = $values['email'] ?? null;
        $this->panel = $values['panel'] ?? null;
        $this->reviewsCompleted = $values['reviewsCompleted'] ?? null;
        $this->reviewsAssigned = $values['reviewsAssigned'] ?? null;
        $this->isReadOnly = $values['isReadOnly'] ?? null;
        $this->isArchived = $values['isArchived'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
