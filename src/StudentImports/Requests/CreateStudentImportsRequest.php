<?php

namespace Awardspring\StudentImports\Requests;

use Awardspring\Core\Json\JsonSerializableType;
use Awardspring\Utils\File;

class CreateStudentImportsRequest extends JsonSerializableType
{
    /**
     * @var ?File $file
     */
    public ?File $file;

    /**
     * @param array{
     *   file?: ?File,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->file = $values['file'] ?? null;
    }
}
