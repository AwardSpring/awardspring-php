<?php

namespace Awardspring\Students\Requests;

use Awardspring\Core\Json\JsonSerializableType;

class GetAnswersStudentsRequest extends JsonSerializableType
{
    /**
     * @var string $q
     */
    public string $q;

    /**
     * @var ?string $awardCycleId
     */
    public ?string $awardCycleId;

    /**
     * @param array{
     *   q: string,
     *   awardCycleId?: ?string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->q = $values['q'];
        $this->awardCycleId = $values['awardCycleId'] ?? null;
    }
}
