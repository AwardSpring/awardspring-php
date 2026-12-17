<?php

namespace Awardspring\Types;

enum DonorV1Level: string
{
    case Annual = "Annual";
    case Mid = "Mid";
    case Major = "Major";
    case Principal = "Principal";
}
