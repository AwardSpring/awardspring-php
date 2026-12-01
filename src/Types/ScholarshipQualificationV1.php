<?php

namespace Awardspring\Types;

use Awardspring\Core\Json\JsonSerializableType;
use Awardspring\Core\Json\JsonProperty;
use Awardspring\Core\Types\ArrayType;

/**
 * Whether one student qualifies for one scholarship, as saved by the last matching run.
 */
class ScholarshipQualificationV1 extends JsonSerializableType
{
    /**
     * @var ?string $scholarshipId The scholarship's stored ID.
     */
    #[JsonProperty('scholarship_id')]
    public ?string $scholarshipId;

    /**
     * @var ?string $scholarshipName The scholarship's name.
     */
    #[JsonProperty('scholarship_name')]
    public ?string $scholarshipName;

    /**
     * @var ?value-of<QualificationVerdictV1> $verdict
     */
    #[JsonProperty('verdict')]
    public ?string $verdict;

    /**
     * @var ?array<MissedRuleV1> $missedRules The qualifications the student misses today. Empty unless the verdict is not_qualified.
     */
    #[JsonProperty('missed_rules'), ArrayType([MissedRuleV1::class])]
    public ?array $missedRules;

    /**
     * @var ?string $note A plain-language explanation when the rules alone do not explain the verdict, otherwise null.
     */
    #[JsonProperty('note')]
    public ?string $note;

    /**
     * @param array{
     *   scholarshipId?: ?string,
     *   scholarshipName?: ?string,
     *   verdict?: ?value-of<QualificationVerdictV1>,
     *   missedRules?: ?array<MissedRuleV1>,
     *   note?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->scholarshipId = $values['scholarshipId'] ?? null;
        $this->scholarshipName = $values['scholarshipName'] ?? null;
        $this->verdict = $values['verdict'] ?? null;
        $this->missedRules = $values['missedRules'] ?? null;
        $this->note = $values['note'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
