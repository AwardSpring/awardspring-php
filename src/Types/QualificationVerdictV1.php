<?php

namespace Awardspring\Types;

enum QualificationVerdictV1: string
{
    case Qualified = "qualified";
    case NotQualified = "not_qualified";
    case NotCheckedYet = "not_checked_yet";
}
