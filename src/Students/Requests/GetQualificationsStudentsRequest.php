<?php

namespace Awardspring\Students\Requests;

use Awardspring\Core\Json\JsonSerializableType;

class GetQualificationsStudentsRequest extends JsonSerializableType
{
    /**
     * @var ?string $awardCycleId
     */
    public ?string $awardCycleId;

    /**
     * @var ?string $verdict
     */
    public ?string $verdict;

    /**
     * @var ?string $scholarshipId
     */
    public ?string $scholarshipId;

    /**
     * @param array{
     *   awardCycleId?: ?string,
     *   verdict?: ?string,
     *   scholarshipId?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->awardCycleId = $values['awardCycleId'] ?? null;
        $this->verdict = $values['verdict'] ?? null;
        $this->scholarshipId = $values['scholarshipId'] ?? null;
    }
}
