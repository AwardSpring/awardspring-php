<?php

namespace Awardspring\Types;

use Awardspring\Core\Json\JsonSerializableType;
use Awardspring\Core\Json\JsonProperty;
use Awardspring\Core\Types\ArrayType;

/**
 * One of the institution's gift custom fields, with this gift's or pledge's answer.
 */
class GiftCustomFieldAnswerV1 extends JsonSerializableType
{
    /**
     * @var ?string $name The field's name. Fields are identified by name.
     */
    #[JsonProperty('name')]
    public ?string $name;

    /**
     * The kind of answer the field takes: `text`, `number`, `date`, `single_select`,
     * `multiple_select`, or `other` for a kind the settings screen no longer offers.
     *
     * @var ?string $kind
     */
    #[JsonProperty('kind')]
    public ?string $kind;

    /**
     * The answer to a field that is not a `single_select` or `multiple_select`, or `null` when there is
     * no answer or the field takes choices. A date answer is written `yyyy-MM-dd`. Several answers to one field
     * are joined with a comma and a space.
     *
     * @var ?string $value
     */
    #[JsonProperty('value')]
    public ?string $value;

    /**
     * The chosen options of a `single_select` or `multiple_select` field, in the order the field lists them.
     * Empty when none is chosen or the field does not take choices.
     *
     * @var ?array<string> $selected
     */
    #[JsonProperty('selected'), ArrayType(['string'])]
    public ?array $selected;

    /**
     * @param array{
     *   name?: ?string,
     *   kind?: ?string,
     *   value?: ?string,
     *   selected?: ?array<string>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->name = $values['name'] ?? null;
        $this->kind = $values['kind'] ?? null;
        $this->value = $values['value'] ?? null;
        $this->selected = $values['selected'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
