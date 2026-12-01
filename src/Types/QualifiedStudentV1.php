<?php

namespace Awardspring\Types;

use Awardspring\Core\Json\JsonSerializableType;
use Awardspring\Core\Json\JsonProperty;

/**
 * A student with a saved Qualified status for a scholarship who has not applied to it. Names only, with the scholarship and award cycle it was read in.
 */
class QualifiedStudentV1 extends JsonSerializableType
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
     * @var ?string $userId The student's stored ID, the `id` the Students endpoints return. Named `user_id` because `student_id` is the school-assigned student number everywhere in v1.
     */
    #[JsonProperty('user_id')]
    public ?string $userId;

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
     * @var ?string $scholarshipId The scholarship's stored ID, the `id` the Scholarships endpoints return.
     */
    #[JsonProperty('scholarship_id')]
    public ?string $scholarshipId;

    /**
     * @var ?string $scholarshipName The scholarship's name.
     */
    #[JsonProperty('scholarship_name')]
    public ?string $scholarshipName;

    /**
     * @var ?string $awardCycleId The stored ID of the award cycle the scholarship, and so this list, is read in.
     */
    #[JsonProperty('award_cycle_id')]
    public ?string $awardCycleId;

    /**
     * @var ?string $awardCycleName The name of the award cycle the scholarship, and so this list, is read in.
     */
    #[JsonProperty('award_cycle_name')]
    public ?string $awardCycleName;

    /**
     * @param array{
     *   object?: ?string,
     *   userId?: ?string,
     *   firstName?: ?string,
     *   lastName?: ?string,
     *   scholarshipId?: ?string,
     *   scholarshipName?: ?string,
     *   awardCycleId?: ?string,
     *   awardCycleName?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->object = $values['object'] ?? null;
        $this->userId = $values['userId'] ?? null;
        $this->firstName = $values['firstName'] ?? null;
        $this->lastName = $values['lastName'] ?? null;
        $this->scholarshipId = $values['scholarshipId'] ?? null;
        $this->scholarshipName = $values['scholarshipName'] ?? null;
        $this->awardCycleId = $values['awardCycleId'] ?? null;
        $this->awardCycleName = $values['awardCycleName'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
