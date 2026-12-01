<?php

namespace Awardspring\Types;

use Awardspring\Core\Json\JsonSerializableType;
use Awardspring\Core\Json\JsonProperty;
use Awardspring\Core\Types\ArrayType;

/**
 * How far each reviewer of one review group has got. Carries `"object": "review_progress"`.
 */
class ReviewProgressV1 extends JsonSerializableType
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
     * @var ?string $reviewGroupId The stored ID of the review group.
     */
    #[JsonProperty('review_group_id')]
    public ?string $reviewGroupId;

    /**
     * @var ?string $reviewGroupName
     */
    #[JsonProperty('review_group_name')]
    public ?string $reviewGroupName;

    /**
     * @var ?string $awardCycleId
     */
    #[JsonProperty('award_cycle_id')]
    public ?string $awardCycleId;

    /**
     * @var ?string $awardCycleName
     */
    #[JsonProperty('award_cycle_name')]
    public ?string $awardCycleName;

    /**
     * @var ?bool $hasTwoPanels True when the group reviews in two panels, numbered 1 and 2.
     */
    #[JsonProperty('has_two_panels')]
    public ?bool $hasTwoPanels;

    /**
     * @var ?int $reviewsCompleted Finished reviews across the reviewers listed.
     */
    #[JsonProperty('reviews_completed')]
    public ?int $reviewsCompleted;

    /**
     * @var ?int $reviewsAssigned Assigned reviews across the reviewers listed.
     */
    #[JsonProperty('reviews_assigned')]
    public ?int $reviewsAssigned;

    /**
     * @var ?array<ReviewProgressReviewerV1> $reviewers One entry per reviewer per panel, by panel then name.
     */
    #[JsonProperty('reviewers'), ArrayType([ReviewProgressReviewerV1::class])]
    public ?array $reviewers;

    /**
     * @param array{
     *   object?: ?string,
     *   reviewGroupId?: ?string,
     *   reviewGroupName?: ?string,
     *   awardCycleId?: ?string,
     *   awardCycleName?: ?string,
     *   hasTwoPanels?: ?bool,
     *   reviewsCompleted?: ?int,
     *   reviewsAssigned?: ?int,
     *   reviewers?: ?array<ReviewProgressReviewerV1>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->object = $values['object'] ?? null;
        $this->reviewGroupId = $values['reviewGroupId'] ?? null;
        $this->reviewGroupName = $values['reviewGroupName'] ?? null;
        $this->awardCycleId = $values['awardCycleId'] ?? null;
        $this->awardCycleName = $values['awardCycleName'] ?? null;
        $this->hasTwoPanels = $values['hasTwoPanels'] ?? null;
        $this->reviewsCompleted = $values['reviewsCompleted'] ?? null;
        $this->reviewsAssigned = $values['reviewsAssigned'] ?? null;
        $this->reviewers = $values['reviewers'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
