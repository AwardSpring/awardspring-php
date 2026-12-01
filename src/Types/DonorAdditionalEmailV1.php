<?php

namespace Awardspring\Types;

use Awardspring\Core\Json\JsonSerializableType;
use Awardspring\Core\Json\JsonProperty;

/**
 * One of a donor's additional emails, the ones listed under the main email on the donor's Contact card.
 */
class DonorAdditionalEmailV1 extends JsonSerializableType
{
    /**
     * @var ?string $email The email address.
     */
    #[JsonProperty('email')]
    public ?string $email;

    /**
     * @var ?string $type The label the school gave the email, such as Home or Work, or `null` when it has none.
     */
    #[JsonProperty('type')]
    public ?string $type;

    /**
     * @param array{
     *   email?: ?string,
     *   type?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->email = $values['email'] ?? null;
        $this->type = $values['type'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
