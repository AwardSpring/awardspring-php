<?php

namespace Awardspring\Types;

use Awardspring\Core\Json\JsonSerializableType;
use Awardspring\Core\Json\JsonProperty;

/**
 * One row of an import's file that did not import, with the same wording the Import page and its download show.
 * Carries `"object": "student_import_problem"`. Problems have no ID of their own.
 */
class StudentImportProblemV1 extends JsonSerializableType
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
     * @var ?string $type `email_conflict` for a row whose email belongs to an existing account that has no student ID, otherwise `other`.
     */
    #[JsonProperty('type')]
    public ?string $type;

    /**
     * @var ?string $studentId The student number from the row, read through the saved column mapping. Empty when the row has none.
     */
    #[JsonProperty('student_id')]
    public ?string $studentId;

    /**
     * @var ?string $firstName
     */
    #[JsonProperty('first_name')]
    public ?string $firstName;

    /**
     * @var ?string $lastName
     */
    #[JsonProperty('last_name')]
    public ?string $lastName;

    /**
     * @var ?string $email
     */
    #[JsonProperty('email')]
    public ?string $email;

    /**
     * @var ?string $message Why the row did not import, as the Import page words it.
     */
    #[JsonProperty('message')]
    public ?string $message;

    /**
     * @param array{
     *   object?: ?string,
     *   type?: ?string,
     *   studentId?: ?string,
     *   firstName?: ?string,
     *   lastName?: ?string,
     *   email?: ?string,
     *   message?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->object = $values['object'] ?? null;
        $this->type = $values['type'] ?? null;
        $this->studentId = $values['studentId'] ?? null;
        $this->firstName = $values['firstName'] ?? null;
        $this->lastName = $values['lastName'] ?? null;
        $this->email = $values['email'] ?? null;
        $this->message = $values['message'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
