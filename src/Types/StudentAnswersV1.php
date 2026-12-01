<?php

namespace Awardspring\Types;

use Awardspring\Core\Json\JsonSerializableType;
use Awardspring\Core\Json\JsonProperty;
use Awardspring\Core\Types\ArrayType;

/**
 * A student's answers to the application questions whose wording matched the question asked for, one entry per award cycle asked about.
 */
class StudentAnswersV1 extends JsonSerializableType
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
     * @var ?array<StudentAnswersCycleV1> $awardCycles
     */
    #[JsonProperty('award_cycles'), ArrayType([StudentAnswersCycleV1::class])]
    public ?array $awardCycles;

    /**
     * @param array{
     *   object?: ?string,
     *   userId?: ?string,
     *   awardCycles?: ?array<StudentAnswersCycleV1>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->object = $values['object'] ?? null;
        $this->userId = $values['userId'] ?? null;
        $this->awardCycles = $values['awardCycles'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
