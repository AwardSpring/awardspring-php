<?php

namespace Awardspring\ReviewerAssignments\Requests;

use Awardspring\Core\Json\JsonSerializableType;
use Awardspring\ReviewerAssignments\Types\ListProgressReviewerAssignmentsRequestIncludeItem;

class ListProgressReviewerAssignmentsRequest extends JsonSerializableType
{
    /**
     * @var ?string $reviewGroupId Optional: one review group by its stored ID (`?review_group_id=`).
     */
    public ?string $reviewGroupId;

    /**
     * Optional, instead of `review_group_id`: one review group by name (`?review_group_name=`), matched
     * whole and ignoring case, or else as part of a name.
     *
     * @var ?string $reviewGroupName
     */
    public ?string $reviewGroupName;

    /**
     * Optional (`?award_cycle_id=`): the award cycle whose groups to list, or with `review_group_name`
     * the cycle to look for the name in. Leave it out to list the current award cycle's groups.
     *
     * @var ?string $awardCycleId
     */
    public ?string $awardCycleId;

    /**
     * @var ?bool $behindOnly Optional (`?behind_only=true`): list only reviewers who have finished fewer reviews than they were given.
     */
    public ?bool $behindOnly;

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
     * @var ?array<value-of<ListProgressReviewerAssignmentsRequestIncludeItem>> $include Optional extras to add to the response, comma-separated. `total_count` is the only supported value: it adds `total_count`, the number of records that match this request across all pages. The count is taken fresh at the moment of each request, so it can change while you page; ask for it on the first page. Without it, `total_count` is left out of the response. Asking or not never invalidates a cursor. Any other value returns `400 validation_failed`.
     */
    public ?array $include;

    /**
     * @param array{
     *   reviewGroupId?: ?string,
     *   reviewGroupName?: ?string,
     *   awardCycleId?: ?string,
     *   behindOnly?: ?bool,
     *   limit?: ?int,
     *   startingAfter?: ?string,
     *   endingBefore?: ?string,
     *   include?: ?array<value-of<ListProgressReviewerAssignmentsRequestIncludeItem>>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->reviewGroupId = $values['reviewGroupId'] ?? null;
        $this->reviewGroupName = $values['reviewGroupName'] ?? null;
        $this->awardCycleId = $values['awardCycleId'] ?? null;
        $this->behindOnly = $values['behindOnly'] ?? null;
        $this->limit = $values['limit'] ?? null;
        $this->startingAfter = $values['startingAfter'] ?? null;
        $this->endingBefore = $values['endingBefore'] ?? null;
        $this->include = $values['include'] ?? null;
    }
}
