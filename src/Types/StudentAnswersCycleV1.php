<?php

namespace Awardspring\Types;

use Awardspring\Core\Json\JsonSerializableType;
use Awardspring\Core\Json\JsonProperty;
use Awardspring\Core\Types\ArrayType;

/**
 * One award cycle's matching questions and the student's answers to them.
 */
class StudentAnswersCycleV1 extends JsonSerializableType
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
     * @var ?array<StudentAnswerV1> $answers One entry per question whose wording matched, worded as this cycle's application words it. Empty when none matched.
     */
    #[JsonProperty('answers'), ArrayType([StudentAnswerV1::class])]
    public ?array $answers;

    /**
     * @param array{
     *   awardCycleId?: ?string,
     *   awardCycleName?: ?string,
     *   answers?: ?array<StudentAnswerV1>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->awardCycleId = $values['awardCycleId'] ?? null;
        $this->awardCycleName = $values['awardCycleName'] ?? null;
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
