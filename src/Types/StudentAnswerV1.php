<?php

namespace Awardspring\Types;

use Awardspring\Core\Json\JsonSerializableType;
use Awardspring\Core\Json\JsonProperty;

/**
 * The student's answer to one question of an award cycle's application.
 */
class StudentAnswerV1 extends JsonSerializableType
{
    /**
     * @var ?string $questionId The stored ID of the question.
     */
    #[JsonProperty('question_id')]
    public ?string $questionId;

    /**
     * @var ?string $question The question as this award cycle's application words it.
     */
    #[JsonProperty('question')]
    public ?string $question;

    /**
     * @var ?string $answer What the student answered, or null when they have not answered.
     */
    #[JsonProperty('answer')]
    public ?string $answer;

    /**
     * @param array{
     *   questionId?: ?string,
     *   question?: ?string,
     *   answer?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->questionId = $values['questionId'] ?? null;
        $this->question = $values['question'] ?? null;
        $this->answer = $values['answer'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
