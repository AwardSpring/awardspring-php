<?php

namespace Awardspring\Types;

use Awardspring\Core\Json\JsonSerializableType;
use Awardspring\Core\Json\JsonProperty;
use Awardspring\Core\Types\ArrayType;

/**
 * One award cycle's qualification results for one student.
 */
class StudentQualificationCycleV1 extends JsonSerializableType
{
    /**
     * @var ?string $awardCycleId The award cycle's stored ID.
     */
    #[JsonProperty('award_cycle_id')]
    public ?string $awardCycleId;

    /**
     * @var ?string $awardCycleName The award cycle's name.
     */
    #[JsonProperty('award_cycle_name')]
    public ?string $awardCycleName;

    /**
     * @var ?array<ScholarshipQualificationV1> $scholarships One result per scholarship in the cycle that the caller can see.
     */
    #[JsonProperty('scholarships'), ArrayType([ScholarshipQualificationV1::class])]
    public ?array $scholarships;

    /**
     * @var ?int $scholarshipsLeftOut How many scholarships in the cycle were left out because they are outside the caller's departments.
     */
    #[JsonProperty('scholarships_left_out')]
    public ?int $scholarshipsLeftOut;

    /**
     * @var ?array<StudentAnswerV1> $answers The student's answers to the questions whose wording matched the question asked for. Filled only when the assistant asks about specific questions; always null on `GET /api/v1/students/{id}/qualifications`, which takes no question wording. `GET /api/v1/students/{id}/answers` is how to read answers.
     */
    #[JsonProperty('answers'), ArrayType([StudentAnswerV1::class])]
    public ?array $answers;

    /**
     * @param array{
     *   awardCycleId?: ?string,
     *   awardCycleName?: ?string,
     *   scholarships?: ?array<ScholarshipQualificationV1>,
     *   scholarshipsLeftOut?: ?int,
     *   answers?: ?array<StudentAnswerV1>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->awardCycleId = $values['awardCycleId'] ?? null;
        $this->awardCycleName = $values['awardCycleName'] ?? null;
        $this->scholarships = $values['scholarships'] ?? null;
        $this->scholarshipsLeftOut = $values['scholarshipsLeftOut'] ?? null;
        $this->answers = $values['answers'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
