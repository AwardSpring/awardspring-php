<?php

namespace Awardspring\Types;

use Awardspring\Core\Json\JsonSerializableType;
use Awardspring\Core\Json\JsonProperty;

/**
 * One qualification the student does not meet today.
 */
class MissedRuleV1 extends JsonSerializableType
{
    /**
     * @var ?string $group The scholarship's qualification group the rule sits in, for example Group 1. A student qualifies by meeting every rule of any one group.
     */
    #[JsonProperty('group')]
    public ?string $group;

    /**
     * @var ?string $text The qualification as the scholarship words it.
     */
    #[JsonProperty('text')]
    public ?string $text;

    /**
     * @var ?string $studentAnswer What the student answered, or null when they have not answered or the rule is judged on another award.
     */
    #[JsonProperty('student_answer')]
    public ?string $studentAnswer;

    /**
     * @param array{
     *   group?: ?string,
     *   text?: ?string,
     *   studentAnswer?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->group = $values['group'] ?? null;
        $this->text = $values['text'] ?? null;
        $this->studentAnswer = $values['studentAnswer'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
