<?php

namespace Awardspring\Donors\Requests;

use Awardspring\Core\Json\JsonSerializableType;
use Awardspring\Donors\Types\ListDonorsRequestLevelItem;
use Awardspring\Donors\Types\ListDonorsRequestGivingStatusItem;
use Awardspring\Donors\Types\ListDonorsRequestSort;
use Awardspring\Donors\Types\ListDonorsRequestIncludeItem;

class ListDonorsRequest extends JsonSerializableType
{
    /**
     * Search text (`?q=`), at least `2` characters; a shorter search returns
     * `400 validation_failed`. Each word must match the start of a word in the donor's first
     * name, last name or organization, or the start of their email address, ignoring case:
     * `co` finds `Coworking` and `cole@school.edu` but not `Waco`. Where digits
     * and letters touch, a word is also split there, so `25co` searches as `25 co`. A
     * search with no spaces also matches the start of the full name or organization with its
     * spaces taken out, so `janesmith` finds Jane Smith. Leave it out to list every donor.
     *
     * @var ?string $q
     */
    public ?string $q;

    /**
     * Only donors whose External ID is exactly this (`?external_id=`), ignoring case and spaces around it:
     * `90006` finds a donor whose External ID is `90006` but not one whose External ID is
     * `900060`. A donor with no email is found too. Works with `q`, `level`,
     * `giving_status` and the custom field filter, and a donor must match all of them. Leave it out for
     * every donor.
     *
     * @var ?string $externalId
     */
    public ?string $externalId;

    /**
     * Only donors at these levels (`?level=`): `Annual`, `Mid`, `Major` or
     * `Principal`, the values of the donor's `level` field, in any case. Send several
     * comma-separated (`level=major,principal`) or repeat the parameter; a donor at any of
     * them is listed. Any other value returns `400 validation_failed`. Level is worked out
     * from giving, so a signed-in user who may not see donors' giving gets
     * `403 permission_denied`. Leave it out for every level.
     *
     * @var ?array<value-of<ListDonorsRequestLevelItem>> $level
     */
    public ?array $level;

    /**
     * Only donors with these giving statuses (`?giving_status=`): `Recurring`, `New`
     * or `Lapsed`, the values of the donor's `giving_status` field, in any case. Send
     * several comma-separated (`giving_status=recurring,new`) or repeat the parameter; a donor
     * with any of them is listed. With `level` as well, a donor must match both. Any other
     * value returns `400 validation_failed`. Giving status is worked out from giving, so a
     * signed-in user who may not see donors' giving gets `403 permission_denied`. Leave it
     * out for every donor, including those with no giving status.
     *
     * @var ?array<value-of<ListDonorsRequestGivingStatusItem>> $givingStatus
     */
    public ?array $givingStatus;

    /**
     * The order to list donors in (`?sort=`): `name`, `last_contacted` or
     * `longest_since_contact`. Leave it out for the default order. Any other value returns
     * `400 validation_failed`.
     *
     * @var ?value-of<ListDonorsRequestSort> $sort
     */
    public ?string $sort;

    /**
     * Set `true` (`?include_custom_fields=true`) to return each donor's answers to the school's donor
     * custom fields in `custom_fields` on every row, the same fields and answers the donor's profile shows. A
     * donor with no answer to a field gets the field with no value. Leave it out, or send `false`, and the
     * rows carry no `custom_fields`.
     *
     * @var ?bool $includeCustomFields
     */
    public ?bool $includeCustomFields;

    /**
     * Only donors whose answer to this donor custom field matches `custom_field_value`
     * (`?custom_field=Favorite Sport&custom_field_value=Basketball`). The name is not case sensitive. A name
     * no donor custom field has, or that more than one has, returns `400 validation_failed`, as does sending
     * it without `custom_field_value`. Only text, number, single select and multiple select fields can be
     * filtered. Leave it out for every donor.
     *
     * @var ?string $customField
     */
    public ?string $customField;

    /**
     * The answer `custom_field` must equal. A text field matches ignoring case, a number field by value (trailing zeros ignored), and
     * a select field when the donor chose the option with that name (any chosen option, for a multiple select).
     * Sending it without `custom_field` returns `400 validation_failed`.
     *
     * @var ?string $customFieldValue
     */
    public ?string $customFieldValue;

    /**
     * Only donors that changed at or after this time (`?changed_since=`), in UTC epoch seconds, such
     * as `1767225600`. The list is then in the order the donors changed, oldest change first, and
     * includes donors whose record was archived, marked `archived: true`. With no
     * `level`, `giving_status` or `custom_field`, it also lists each donor removed since that time,
     * with only its `id`, `deleted` and `removed_at`, including a person who stops being a donor but
     * keeps their account. Such a person who becomes a donor again is listed again, as a change after the
     * removal, with the same `id`. A list narrowed by any of those filters leaves removals out, so a sync
     * client keeps one `changed_since` sync with no other filter to learn of them. Start the next sync from the list's
     * `complete_up_to`. A time in the future, or anything but a whole number of seconds, returns
     * `400 validation_failed`. It cannot be combined with `q`, `external_id` or `sort`.
     *
     * @var ?int $changedSince
     */
    public ?int $changedSince;

    /**
     * @var ?int $limit Page size. Defaults to 25. Values outside 1–100 are clamped rather than rejected.
     */
    public ?int $limit;

    /**
     * @var ?string $startingAfter Opaque cursor. Pass the `next_cursor` from the previous page to page forward. Send it or `ending_before`, never both: a request with both returns `400 validation_failed`.
     */
    public ?string $startingAfter;

    /**
     * @var ?string $endingBefore Opaque cursor. Pass the `previous_cursor` from the current page to page backward. Send it or `starting_after`, never both: a request with both returns `400 validation_failed`.
     */
    public ?string $endingBefore;

    /**
     * @var ?array<value-of<ListDonorsRequestIncludeItem>> $include Optional extras to add to the response, comma-separated. `total_count` is the only supported value: it adds `total_count`, the number of records that match this request across all pages. The count is taken fresh at the moment of each request, so it can change while you page; ask for it on the first page. Without it, `total_count` is left out of the response. Asking or not never invalidates a cursor. Any other value returns `400 validation_failed`.
     */
    public ?array $include;

    /**
     * @param array{
     *   q?: ?string,
     *   externalId?: ?string,
     *   level?: ?array<value-of<ListDonorsRequestLevelItem>>,
     *   givingStatus?: ?array<value-of<ListDonorsRequestGivingStatusItem>>,
     *   sort?: ?value-of<ListDonorsRequestSort>,
     *   includeCustomFields?: ?bool,
     *   customField?: ?string,
     *   customFieldValue?: ?string,
     *   changedSince?: ?int,
     *   limit?: ?int,
     *   startingAfter?: ?string,
     *   endingBefore?: ?string,
     *   include?: ?array<value-of<ListDonorsRequestIncludeItem>>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->q = $values['q'] ?? null;
        $this->externalId = $values['externalId'] ?? null;
        $this->level = $values['level'] ?? null;
        $this->givingStatus = $values['givingStatus'] ?? null;
        $this->sort = $values['sort'] ?? null;
        $this->includeCustomFields = $values['includeCustomFields'] ?? null;
        $this->customField = $values['customField'] ?? null;
        $this->customFieldValue = $values['customFieldValue'] ?? null;
        $this->changedSince = $values['changedSince'] ?? null;
        $this->limit = $values['limit'] ?? null;
        $this->startingAfter = $values['startingAfter'] ?? null;
        $this->endingBefore = $values['endingBefore'] ?? null;
        $this->include = $values['include'] ?? null;
    }
}
