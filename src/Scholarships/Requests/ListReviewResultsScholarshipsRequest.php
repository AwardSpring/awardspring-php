<?php

namespace Awardspring\Scholarships\Requests;

use Awardspring\Core\Json\JsonSerializableType;

class ListReviewResultsScholarshipsRequest extends JsonSerializableType
{
    /**
     * @var ?int $limit How many top applicants to list (`?limit=`). Defaults to 25 and is capped at 100.
     */
    public ?int $limit;

    /**
     * @param array{
     *   limit?: ?int,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->limit = $values['limit'] ?? null;
    }
}
