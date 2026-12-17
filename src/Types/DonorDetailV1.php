<?php

namespace Awardspring\Types;

use Awardspring\Core\Json\JsonSerializableType;
use Awardspring\Core\Json\JsonProperty;
use Awardspring\Core\Types\ArrayType;

class DonorDetailV1 extends JsonSerializableType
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
     * @var ?DonorQuickStatsV1 $quickStats
     */
    #[JsonProperty('quick_stats')]
    public ?DonorQuickStatsV1 $quickStats;

    /**
     * The names of the tags on this donor, in the order the institution lists its tags. Empty when the donor has
     * none.
     *
     * @var ?array<string> $tags
     */
    #[JsonProperty('tags'), ArrayType(['string'])]
    public ?array $tags;

    /**
     * The institution's donor custom fields that apply to this kind of donor (individual or organization), in the
     * order the institution lists them, each with this donor's answer. A field the donor has not answered is
     * included with no answer.
     *
     * @var ?array<DonorCustomFieldV1> $customFields
     */
    #[JsonProperty('custom_fields'), ArrayType([DonorCustomFieldV1::class])]
    public ?array $customFields;

    /**
     * The kinds of email this donor is opted out of: by their own unsubscribe or spam complaint, by the institution,
     * or by the platform after their address bounced, as AwardSpring's donor page shows them. Each is one of
     * `campaign`, `newsletter`, `event_invitations` or `giving_renewal_asks`; more may be
     * added, so ignore a value you do not recognize. Receipts, thank-you letters and impact reports are always
     * sent and never appear. Empty when the donor has opted out of nothing.
     *
     * @var ?array<string> $emailOptOuts
     */
    #[JsonProperty('email_opt_outs'), ArrayType(['string'])]
    public ?array $emailOptOuts;

    /**
     * The donor's additional emails, the ones listed under the main email on the donor's Contact card, each with
     * its type, in the card's order. Empty when the donor has none, and empty when the donor's contact details are
     * hidden from the person reading.
     *
     * @var ?array<DonorAdditionalEmailV1> $additionalEmails
     */
    #[JsonProperty('additional_emails'), ArrayType([DonorAdditionalEmailV1::class])]
    public ?array $additionalEmails;

    /**
     * The donor's links to other donors, as the donor's page lists them on this donor's side, each with the other
     * donor's id, name and type. Empty when the donor has none. Older free-text relationships that are not
     * linked to another donor are not included.
     *
     * @var ?array<DonorRelationshipV1> $relationships
     */
    #[JsonProperty('relationships'), ArrayType([DonorRelationshipV1::class])]
    public ?array $relationships;

    /**
     * The donor's stored ID: 9 characters, sent exactly as stored. A dry-run create returns
     * `null`, because no donor was saved.
     *
     * @var ?string $id
     */
    #[JsonProperty('id')]
    public ?string $id;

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
     * @var ?string $phone
     */
    #[JsonProperty('phone')]
    public ?string $phone;

    /**
     * The donor's External ID, the ID the institution gives the donor in its own files and shows as External
     * System ID on the donor's page. Null when the donor has none.
     *
     * @var ?string $externalId
     */
    #[JsonProperty('external_id')]
    public ?string $externalId;

    /**
     * Whether this is an individual donor or a donor organization: `Individual` or
     * `Organization`. Mirrors the `role` field on the create request.
     *
     * @var ?value-of<DonorDetailV1Role> $role
     */
    #[JsonProperty('role')]
    public ?string $role;

    /**
     * Whether the donor's record is archived, the way AwardSpring shows it. `true` when the
     * account is not active, or when the person is a donor only through an extra Donor role and that role
     * is archived; `false` for an active donor, and again once the donor is restored. Archiving and
     * restoring each move `last_changed_at`, so a donors list requested with `changed_since`
     * lists an archived donor marked `true` and a restored one marked `false`; archiving never
     * removes a donor from that list.
     *
     * @var ?bool $archived
     */
    #[JsonProperty('archived')]
    public ?bool $archived;

    /**
     * @var ?int $dateOfBirth
     */
    #[JsonProperty('date_of_birth')]
    public ?int $dateOfBirth;

    /**
     * @var ?string $birthMonth
     */
    #[JsonProperty('birth_month')]
    public ?string $birthMonth;

    /**
     * @var ?int $birthDay
     */
    #[JsonProperty('birth_day')]
    public ?int $birthDay;

    /**
     * @var ?int $birthYear
     */
    #[JsonProperty('birth_year')]
    public ?int $birthYear;

    /**
     * @var ?string $address1
     */
    #[JsonProperty('address1')]
    public ?string $address1;

    /**
     * @var ?string $address2
     */
    #[JsonProperty('address2')]
    public ?string $address2;

    /**
     * @var ?string $city
     */
    #[JsonProperty('city')]
    public ?string $city;

    /**
     * @var ?string $state
     */
    #[JsonProperty('state')]
    public ?string $state;

    /**
     * @var ?string $county
     */
    #[JsonProperty('county')]
    public ?string $county;

    /**
     * @var ?string $zipCode
     */
    #[JsonProperty('zip_code')]
    public ?string $zipCode;

    /**
     * @var ?int $country
     */
    #[JsonProperty('country')]
    public ?int $country;

    /**
     * @var ?string $jobTitle
     */
    #[JsonProperty('job_title')]
    public ?string $jobTitle;

    /**
     * @var ?string $workEmail
     */
    #[JsonProperty('work_email')]
    public ?string $workEmail;

    /**
     * @var ?string $workPhone
     */
    #[JsonProperty('work_phone')]
    public ?string $workPhone;

    /**
     * @var ?string $companyName
     */
    #[JsonProperty('company_name')]
    public ?string $companyName;

    /**
     * @var ?string $organizationName
     */
    #[JsonProperty('organization_name')]
    public ?string $organizationName;

    /**
     * @var ?string $publicOrganizationName
     */
    #[JsonProperty('public_organization_name')]
    public ?string $publicOrganizationName;

    /**
     * @var ?bool $makeProfilePrivate
     */
    #[JsonProperty('make_profile_private')]
    public ?bool $makeProfilePrivate;

    /**
     * @var ?string $publicFirstName
     */
    #[JsonProperty('public_first_name')]
    public ?string $publicFirstName;

    /**
     * @var ?string $publicLastName
     */
    #[JsonProperty('public_last_name')]
    public ?string $publicLastName;

    /**
     * @var ?string $website
     */
    #[JsonProperty('website')]
    public ?string $website;

    /**
     * @var ?string $facebookUrl
     */
    #[JsonProperty('facebook_url')]
    public ?string $facebookUrl;

    /**
     * @var ?string $twitterUrl
     */
    #[JsonProperty('twitter_url')]
    public ?string $twitterUrl;

    /**
     * @var ?string $linkedInUrl
     */
    #[JsonProperty('linked_in_url')]
    public ?string $linkedInUrl;

    /**
     * @var ?string $photoUrl
     */
    #[JsonProperty('photo_url')]
    public ?string $photoUrl;

    /**
     * @var ?string $description
     */
    #[JsonProperty('description')]
    public ?string $description;

    /**
     * @var ?string $notes
     */
    #[JsonProperty('notes')]
    public ?string $notes;

    /**
     * @var ?bool $includeSoftCredits
     */
    #[JsonProperty('include_soft_credits')]
    public ?bool $includeSoftCredits;

    /**
     * The donor's level: `Annual`, `Mid`, `Major` or `Principal`. It is the
     * level the institution's donor portal shows this donor, worked out from the total of every
     * gift recorded for them: under $1,000 is `Annual`, from $1,000 is `Mid`, from
     * $25,000 is `Major` and from $1,000,000 is `Principal`. When staff have set or held
     * the donor's level by hand, that level is shown instead. Null when the request is made as a
     * signed-in user who may not see donors' giving. The same value the donors list shows for this
     * donor. Null on a dry-run create, because no donor was saved.
     *
     * @var ?value-of<DonorDetailV1Level> $level
     */
    #[JsonProperty('level')]
    public ?string $level;

    /**
     * The donor's giving status: `Recurring`, `New` or `Lapsed`.
     * `Recurring` means the donor has a recurring gift that is still running (it has not been
     * cancelled or stopped, and its end date, if it has one, has not arrived) and at least one
     * payment from it has gone through. Otherwise the donor's gift dates decide: `New` means
     * their first gift was in the last 12 months, and `Lapsed` means their last gift was more
     * than 12 months ago. The 12 months count back from the moment of the request, not from the
     * start of a fiscal year. A donor who fits more than one is `Recurring` before `New`,
     * and `New` before `Lapsed`. Null for a donor who has never given, or whose first gift
     * was more than 12 months ago and who has given again within the last 12 months. Also null
     * when the request is made as a signed-in user who may not see donors' giving. The same value
     * the donors list shows for this donor. Null on a dry-run create, because no donor was saved.
     *
     * @var ?value-of<DonorDetailV1GivingStatus> $givingStatus
     */
    #[JsonProperty('giving_status')]
    public ?string $givingStatus;

    /**
     * When anything stored on the donor that the API returns last changed, in UTC epoch seconds: their
     * name, contact details, profile, whether their donor record is archived, the tags on them, their answers
     * to the school's donor custom fields, or which kinds of email they are opted out of. Renaming a tag, a
     * custom field or one of its choices does not count, because it changes the school's list, not the
     * donor. Adding the donor counts as
     * a change; their gifts and pledges do not. Null only on a dry-run create, because no donor was saved.
     * Use it with the donors list's `changed_since` to pick up only the donors that changed.
     *
     * @var ?int $lastChangedAt
     */
    #[JsonProperty('last_changed_at')]
    public ?int $lastChangedAt;

    /**
     * @param array{
     *   object?: ?string,
     *   quickStats?: ?DonorQuickStatsV1,
     *   tags?: ?array<string>,
     *   customFields?: ?array<DonorCustomFieldV1>,
     *   emailOptOuts?: ?array<string>,
     *   additionalEmails?: ?array<DonorAdditionalEmailV1>,
     *   relationships?: ?array<DonorRelationshipV1>,
     *   id?: ?string,
     *   firstName?: ?string,
     *   lastName?: ?string,
     *   email?: ?string,
     *   phone?: ?string,
     *   externalId?: ?string,
     *   role?: ?value-of<DonorDetailV1Role>,
     *   archived?: ?bool,
     *   dateOfBirth?: ?int,
     *   birthMonth?: ?string,
     *   birthDay?: ?int,
     *   birthYear?: ?int,
     *   address1?: ?string,
     *   address2?: ?string,
     *   city?: ?string,
     *   state?: ?string,
     *   county?: ?string,
     *   zipCode?: ?string,
     *   country?: ?int,
     *   jobTitle?: ?string,
     *   workEmail?: ?string,
     *   workPhone?: ?string,
     *   companyName?: ?string,
     *   organizationName?: ?string,
     *   publicOrganizationName?: ?string,
     *   makeProfilePrivate?: ?bool,
     *   publicFirstName?: ?string,
     *   publicLastName?: ?string,
     *   website?: ?string,
     *   facebookUrl?: ?string,
     *   twitterUrl?: ?string,
     *   linkedInUrl?: ?string,
     *   photoUrl?: ?string,
     *   description?: ?string,
     *   notes?: ?string,
     *   includeSoftCredits?: ?bool,
     *   level?: ?value-of<DonorDetailV1Level>,
     *   givingStatus?: ?value-of<DonorDetailV1GivingStatus>,
     *   lastChangedAt?: ?int,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->object = $values['object'] ?? null;
        $this->quickStats = $values['quickStats'] ?? null;
        $this->tags = $values['tags'] ?? null;
        $this->customFields = $values['customFields'] ?? null;
        $this->emailOptOuts = $values['emailOptOuts'] ?? null;
        $this->additionalEmails = $values['additionalEmails'] ?? null;
        $this->relationships = $values['relationships'] ?? null;
        $this->id = $values['id'] ?? null;
        $this->firstName = $values['firstName'] ?? null;
        $this->lastName = $values['lastName'] ?? null;
        $this->email = $values['email'] ?? null;
        $this->phone = $values['phone'] ?? null;
        $this->externalId = $values['externalId'] ?? null;
        $this->role = $values['role'] ?? null;
        $this->archived = $values['archived'] ?? null;
        $this->dateOfBirth = $values['dateOfBirth'] ?? null;
        $this->birthMonth = $values['birthMonth'] ?? null;
        $this->birthDay = $values['birthDay'] ?? null;
        $this->birthYear = $values['birthYear'] ?? null;
        $this->address1 = $values['address1'] ?? null;
        $this->address2 = $values['address2'] ?? null;
        $this->city = $values['city'] ?? null;
        $this->state = $values['state'] ?? null;
        $this->county = $values['county'] ?? null;
        $this->zipCode = $values['zipCode'] ?? null;
        $this->country = $values['country'] ?? null;
        $this->jobTitle = $values['jobTitle'] ?? null;
        $this->workEmail = $values['workEmail'] ?? null;
        $this->workPhone = $values['workPhone'] ?? null;
        $this->companyName = $values['companyName'] ?? null;
        $this->organizationName = $values['organizationName'] ?? null;
        $this->publicOrganizationName = $values['publicOrganizationName'] ?? null;
        $this->makeProfilePrivate = $values['makeProfilePrivate'] ?? null;
        $this->publicFirstName = $values['publicFirstName'] ?? null;
        $this->publicLastName = $values['publicLastName'] ?? null;
        $this->website = $values['website'] ?? null;
        $this->facebookUrl = $values['facebookUrl'] ?? null;
        $this->twitterUrl = $values['twitterUrl'] ?? null;
        $this->linkedInUrl = $values['linkedInUrl'] ?? null;
        $this->photoUrl = $values['photoUrl'] ?? null;
        $this->description = $values['description'] ?? null;
        $this->notes = $values['notes'] ?? null;
        $this->includeSoftCredits = $values['includeSoftCredits'] ?? null;
        $this->level = $values['level'] ?? null;
        $this->givingStatus = $values['givingStatus'] ?? null;
        $this->lastChangedAt = $values['lastChangedAt'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
