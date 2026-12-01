<?php

namespace Awardspring\Types;

use Awardspring\Core\Json\JsonSerializableType;
use Awardspring\Core\Json\JsonProperty;

/**
 * One applicant's review result for a scholarship, as the Award & Deny grid shows it. Carries
 * `"object": "scholarship_review_result"`.
 */
class ScholarshipReviewResultV1 extends JsonSerializableType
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
     * @var ?string $scholarshipId The stored ID of the scholarship.
     */
    #[JsonProperty('scholarship_id')]
    public ?string $scholarshipId;

    /**
     * @var ?string $scholarshipName
     */
    #[JsonProperty('scholarship_name')]
    public ?string $scholarshipName;

    /**
     * @var ?ReviewerAssignmentPersonV1 $applicant
     */
    #[JsonProperty('applicant')]
    public ?ReviewerAssignmentPersonV1 $applicant;

    /**
     * @var ?string $applicationStatus The application status: `applied`, `awarded` or `denied`.
     */
    #[JsonProperty('application_status')]
    public ?string $applicationStatus;

    /**
     * @var ?int $score The score the grid shows. Null when the applicant has no score yet, never a number standing for that.
     */
    #[JsonProperty('score')]
    public ?int $score;

    /**
     * @var ?int $panel2Score The panel 2 score, only on a scholarship whose review group has two panels. Null when none yet.
     */
    #[JsonProperty('panel2_score')]
    public ?int $panel2Score;

    /**
     * @var ?int $reviewsCompleted
     */
    #[JsonProperty('reviews_completed')]
    public ?int $reviewsCompleted;

    /**
     * @var ?int $reviewsAssigned
     */
    #[JsonProperty('reviews_assigned')]
    public ?int $reviewsAssigned;

    /**
     * @var ?int $panel2ReviewsCompleted Finished reviews on panel 2. Null unless the review group has two panels.
     */
    #[JsonProperty('panel2_reviews_completed')]
    public ?int $panel2ReviewsCompleted;

    /**
     * @var ?int $panel2ReviewsAssigned Assigned reviews on panel 2. Null unless the review group has two panels.
     */
    #[JsonProperty('panel2_reviews_assigned')]
    public ?int $panel2ReviewsAssigned;

    /**
     * @param array{
     *   object?: ?string,
     *   scholarshipId?: ?string,
     *   scholarshipName?: ?string,
     *   applicant?: ?ReviewerAssignmentPersonV1,
     *   applicationStatus?: ?string,
     *   score?: ?int,
     *   panel2Score?: ?int,
     *   reviewsCompleted?: ?int,
     *   reviewsAssigned?: ?int,
     *   panel2ReviewsCompleted?: ?int,
     *   panel2ReviewsAssigned?: ?int,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->object = $values['object'] ?? null;
        $this->scholarshipId = $values['scholarshipId'] ?? null;
        $this->scholarshipName = $values['scholarshipName'] ?? null;
        $this->applicant = $values['applicant'] ?? null;
        $this->applicationStatus = $values['applicationStatus'] ?? null;
        $this->score = $values['score'] ?? null;
        $this->panel2Score = $values['panel2Score'] ?? null;
        $this->reviewsCompleted = $values['reviewsCompleted'] ?? null;
        $this->reviewsAssigned = $values['reviewsAssigned'] ?? null;
        $this->panel2ReviewsCompleted = $values['panel2ReviewsCompleted'] ?? null;
        $this->panel2ReviewsAssigned = $values['panel2ReviewsAssigned'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
