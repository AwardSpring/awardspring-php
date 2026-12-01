<?php

namespace Awardspring\Types;

use Awardspring\Core\Json\JsonSerializableType;
use Awardspring\Core\Json\JsonProperty;

class CampaignListItemV1 extends JsonSerializableType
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
     * @var ?string $id The campaign's stored ID. A gift's `campaign_id` is this value.
     */
    #[JsonProperty('id')]
    public ?string $id;

    /**
     * @var ?string $name
     */
    #[JsonProperty('name')]
    public ?string $name;

    /**
     * @var ?float $goalAmount The campaign's fundraising goal in dollars. Empty when the campaign has no goal. Example: `25000.00`.
     */
    #[JsonProperty('goal_amount')]
    public ?float $goalAmount;

    /**
     * @var ?bool $isActive False for an archived campaign.
     */
    #[JsonProperty('is_active')]
    public ?bool $isActive;

    /**
     * @param array{
     *   object?: ?string,
     *   id?: ?string,
     *   name?: ?string,
     *   goalAmount?: ?float,
     *   isActive?: ?bool,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->object = $values['object'] ?? null;
        $this->id = $values['id'] ?? null;
        $this->name = $values['name'] ?? null;
        $this->goalAmount = $values['goalAmount'] ?? null;
        $this->isActive = $values['isActive'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
