<?php

namespace Awardspring\Types;

use Awardspring\Core\Json\JsonSerializableType;
use Awardspring\Core\Json\JsonProperty;

/**
 * A link from this donor to another donor, as the donor's page lists it on this donor's side.
 */
class DonorRelationshipV1 extends JsonSerializableType
{
    /**
     * @var ?string $donorId The other donor's id.
     */
    #[JsonProperty('donor_id')]
    public ?string $donorId;

    /**
     * @var ?string $name The other donor's name: the organization's name for an organization, otherwise first and last name.
     */
    #[JsonProperty('name')]
    public ?string $name;

    /**
     * What the other donor is to this donor, such as Spouse, Employer or Board Member. Pat's link to Acme Corp
     * reads Employer, and Acme Corp's link to Pat reads Employee. Other is listed only on the donor it was added to.
     *
     * @var ?string $type
     */
    #[JsonProperty('type')]
    public ?string $type;

    /**
     * @param array{
     *   donorId?: ?string,
     *   name?: ?string,
     *   type?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->donorId = $values['donorId'] ?? null;
        $this->name = $values['name'] ?? null;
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
