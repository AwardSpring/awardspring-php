<?php

namespace Awardspring\Types;

use Awardspring\Core\Json\JsonSerializableType;
use Awardspring\Core\Json\JsonProperty;

/**
 * One gift import that created gifts at the institution. Only imports run after gifts began recording the import that
 * created them are listed; an older import created gifts that carry no link to it and never appears. An import that is
 * still running is listed once it finishes.
 */
class GiftImportV1 extends JsonSerializableType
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
     * @var ?string $id The import's stored ID. Pass it as `import_id` where a tool takes one.
     */
    #[JsonProperty('id')]
    public ?string $id;

    /**
     * @var ?int $createdAt When the import was run, in UTC epoch seconds.
     */
    #[JsonProperty('created_at')]
    public ?int $createdAt;

    /**
     * @var ?string $ranByName The name of the person who ran the import, or `AwardSpring staff` when AwardSpring staff ran it for the school. `null` when that person is no longer on file.
     */
    #[JsonProperty('ran_by_name')]
    public ?string $ranByName;

    /**
     * @var ?int $giftsCreated How many gifts (not pledges) the import created and that still exist.
     */
    #[JsonProperty('gifts_created')]
    public ?int $giftsCreated;

    /**
     * @var ?int $giftsAcknowledged How many of those gifts already count as acknowledged: the gift or another line of the same payment has an acknowledgement sent or recorded. A resend is the one case that sends to exactly these; without resend_acknowledged they are skipped.
     */
    #[JsonProperty('gifts_acknowledged')]
    public ?int $giftsAcknowledged;

    /**
     * @param array{
     *   object?: ?string,
     *   id?: ?string,
     *   createdAt?: ?int,
     *   ranByName?: ?string,
     *   giftsCreated?: ?int,
     *   giftsAcknowledged?: ?int,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->object = $values['object'] ?? null;
        $this->id = $values['id'] ?? null;
        $this->createdAt = $values['createdAt'] ?? null;
        $this->ranByName = $values['ranByName'] ?? null;
        $this->giftsCreated = $values['giftsCreated'] ?? null;
        $this->giftsAcknowledged = $values['giftsAcknowledged'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
