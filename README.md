# Awardspring PHP Library

[![fern shield](https://img.shields.io/badge/%F0%9F%8C%BF-Built%20with%20Fern-brightgreen)](https://buildwithfern.com?utm_source=github&utm_medium=github&utm_campaign=readme&utm_source=https%3A%2F%2Fgithub.com%2FAwardSpring%2Fawardspring-php)
[![php shield](https://img.shields.io/badge/php-packagist-pink)](https://packagist.org/packages/awardspring/awardspring-php)

The Awardspring PHP library provides convenient access to the Awardspring APIs from PHP.

## Table of Contents

- [Documentation](#documentation)
- [Requirements](#requirements)
- [Installation](#installation)
- [Usage](#usage)
- [Environments](#environments)
- [Exception Handling](#exception-handling)
- [Pagination](#pagination)
- [Advanced](#advanced)
  - [Custom Client](#custom-client)
  - [Retries](#retries)
  - [Timeouts](#timeouts)
- [Contributing](#contributing)

## Documentation

API reference documentation is available [here](https://docs.awardspring.com).

## Requirements

This SDK requires PHP ^8.1.

## Installation

```sh
composer require awardspring/awardspring-php
```

## Usage

Instantiate and use the client with the following:

```php
<?php

namespace Example;

use Awardspring\AwardspringApiClient;
use Awardspring\Donors\Requests\ListDonorsRequest;

$client = new AwardspringApiClient(
    apiKey: '<value>',
);
$client->donors->list(
    new ListDonorsRequest([]),
);

```

```php
<?php

namespace Example;

use Awardspring\AwardspringApiClient;

$client = new AwardspringApiClient(
    apiKey: '<value>',
);
$client->donors->get(
    'id',
);

```

```php
<?php

namespace Example;

use Awardspring\AwardspringApiClient;
use Awardspring\DonorActivities\Requests\ListDonorActivitiesRequest;

$client = new AwardspringApiClient(
    apiKey: '<value>',
);
$client->donorActivities->list(
    'donorId',
    new ListDonorActivitiesRequest([]),
);

```

```php
<?php

namespace Example;

use Awardspring\AwardspringApiClient;
use Awardspring\DonorActivities\Requests\GetDonorActivitiesRequest;

$client = new AwardspringApiClient(
    apiKey: '<value>',
);
$client->donorActivities->get(
    'donorId',
    'activityId',
    new GetDonorActivitiesRequest([]),
);

```

```php
<?php

namespace Example;

use Awardspring\AwardspringApiClient;
use Awardspring\Gifts\Requests\ListGiftsRequest;

$client = new AwardspringApiClient(
    apiKey: '<value>',
);
$client->gifts->list(
    new ListGiftsRequest([]),
);

```

```php
<?php

namespace Example;

use Awardspring\AwardspringApiClient;

$client = new AwardspringApiClient(
    apiKey: '<value>',
);
$client->gifts->get(
    'id',
);

```

```php
<?php

namespace Example;

use Awardspring\AwardspringApiClient;
use Awardspring\GiftImports\Requests\ListGiftImportsRequest;

$client = new AwardspringApiClient(
    apiKey: '<value>',
);
$client->giftImports->list(
    new ListGiftImportsRequest([]),
);

```

```php
<?php

namespace Example;

use Awardspring\AwardspringApiClient;
use Awardspring\Scholarships\Requests\ListScholarshipsRequest;

$client = new AwardspringApiClient(
    apiKey: '<value>',
);
$client->scholarships->list(
    new ListScholarshipsRequest([]),
);

```

```php
<?php

namespace Example;

use Awardspring\AwardspringApiClient;

$client = new AwardspringApiClient(
    apiKey: '<value>',
);
$client->scholarships->get(
    'scholarshipId',
);

```

```php
<?php

namespace Example;

use Awardspring\AwardspringApiClient;
use Awardspring\Scholarships\Requests\ListAvailableDollarsScholarshipsRequest;

$client = new AwardspringApiClient(
    apiKey: '<value>',
);
$client->scholarships->listAvailableDollars(
    new ListAvailableDollarsScholarshipsRequest([
        'awardCycleId' => 'award_cycle_id',
    ]),
);

```

```php
<?php

namespace Example;

use Awardspring\AwardspringApiClient;
use Awardspring\Scholarships\Requests\GetAvailableDollarsScholarshipsRequest;

$client = new AwardspringApiClient(
    apiKey: '<value>',
);
$client->scholarships->getAvailableDollars(
    'scholarshipId',
    new GetAvailableDollarsScholarshipsRequest([
        'awardCycleId' => 'award_cycle_id',
    ]),
);

```

```php
<?php

namespace Example;

use Awardspring\AwardspringApiClient;
use Awardspring\Scholarships\Requests\ListAwardedStudentsScholarshipsRequest;

$client = new AwardspringApiClient(
    apiKey: '<value>',
);
$client->scholarships->listAwardedStudents(
    new ListAwardedStudentsScholarshipsRequest([
        'awardCycleId' => 'award_cycle_id',
    ]),
);

```

```php
<?php

namespace Example;

use Awardspring\AwardspringApiClient;
use Awardspring\Scholarships\Requests\ListReviewResultsScholarshipsRequest;

$client = new AwardspringApiClient(
    apiKey: '<value>',
);
$client->scholarships->listReviewResults(
    'scholarshipId',
    new ListReviewResultsScholarshipsRequest([]),
);

```

```php
<?php

namespace Example;

use Awardspring\AwardspringApiClient;
use Awardspring\Scholarships\Requests\GetQualifiedStudentsScholarshipsRequest;

$client = new AwardspringApiClient(
    apiKey: '<value>',
);
$client->scholarships->getQualifiedStudents(
    'scholarshipId',
    new GetQualifiedStudentsScholarshipsRequest([]),
);

```

```php
<?php

namespace Example;

use Awardspring\AwardspringApiClient;
use Awardspring\Students\Requests\ListStudentsRequest;

$client = new AwardspringApiClient(
    apiKey: '<value>',
);
$client->students->list(
    new ListStudentsRequest([]),
);

```

```php
<?php

namespace Example;

use Awardspring\AwardspringApiClient;

$client = new AwardspringApiClient(
    apiKey: '<value>',
);
$client->students->get(
    'id',
);

```

```php
<?php

namespace Example;

use Awardspring\AwardspringApiClient;
use Awardspring\Students\Requests\GetQualificationsStudentsRequest;

$client = new AwardspringApiClient(
    apiKey: '<value>',
);
$client->students->getQualifications(
    'id',
    new GetQualificationsStudentsRequest([]),
);

```

```php
<?php

namespace Example;

use Awardspring\AwardspringApiClient;
use Awardspring\Students\Requests\GetAnswersStudentsRequest;

$client = new AwardspringApiClient(
    apiKey: '<value>',
);
$client->students->getAnswers(
    'id',
    new GetAnswersStudentsRequest([
        'q' => 'q',
    ]),
);

```

```php
<?php

namespace Example;

use Awardspring\AwardspringApiClient;

$client = new AwardspringApiClient(
    apiKey: '<value>',
);
$client->studentImports->get(
    'importId',
);

```

```php
<?php

namespace Example;

use Awardspring\AwardspringApiClient;
use Awardspring\StudentImports\Requests\ListProblemsStudentImportsRequest;

$client = new AwardspringApiClient(
    apiKey: '<value>',
);
$client->studentImports->listProblems(
    new ListProblemsStudentImportsRequest([]),
);

```

```php
<?php

namespace Example;

use Awardspring\AwardspringApiClient;
use Awardspring\Applications\Requests\ListApplicationsRequest;

$client = new AwardspringApiClient(
    apiKey: '<value>',
);
$client->applications->list(
    new ListApplicationsRequest([]),
);

```

```php
<?php

namespace Example;

use Awardspring\AwardspringApiClient;
use Awardspring\Awards\Requests\ListAwardsRequest;

$client = new AwardspringApiClient(
    apiKey: '<value>',
);
$client->awards->list(
    new ListAwardsRequest([]),
);

```

```php
<?php

namespace Example;

use Awardspring\AwardspringApiClient;
use Awardspring\Funds\Requests\ListFundsRequest;

$client = new AwardspringApiClient(
    apiKey: '<value>',
);
$client->funds->list(
    new ListFundsRequest([]),
);

```

```php
<?php

namespace Example;

use Awardspring\AwardspringApiClient;
use Awardspring\Campaigns\Requests\ListCampaignsRequest;

$client = new AwardspringApiClient(
    apiKey: '<value>',
);
$client->campaigns->list(
    new ListCampaignsRequest([]),
);

```

```php
<?php

namespace Example;

use Awardspring\AwardspringApiClient;
use Awardspring\AwardCycles\Requests\ListAwardCyclesRequest;

$client = new AwardspringApiClient(
    apiKey: '<value>',
);
$client->awardCycles->list(
    new ListAwardCyclesRequest([]),
);

```

```php
<?php

namespace Example;

use Awardspring\AwardspringApiClient;

$client = new AwardspringApiClient(
    apiKey: '<value>',
);
$client->awardCycles->getCurrent();

```

```php
<?php

namespace Example;

use Awardspring\AwardspringApiClient;

$client = new AwardspringApiClient(
    apiKey: '<value>',
);
$client->awardCycles->getAvailableDollarsSummary(
    'awardCycleId',
);

```

```php
<?php

namespace Example;

use Awardspring\AwardspringApiClient;
use Awardspring\PaymentSchedules\Requests\ListPaymentSchedulesRequest;

$client = new AwardspringApiClient(
    apiKey: '<value>',
);
$client->paymentSchedules->list(
    new ListPaymentSchedulesRequest([]),
);

```

```php
<?php

namespace Example;

use Awardspring\AwardspringApiClient;
use Awardspring\People\Requests\ListPeopleRequest;

$client = new AwardspringApiClient(
    apiKey: '<value>',
);
$client->people->list(
    new ListPeopleRequest([]),
);

```

```php
<?php

namespace Example;

use Awardspring\AwardspringApiClient;
use Awardspring\Departments\Requests\ListDepartmentsRequest;

$client = new AwardspringApiClient(
    apiKey: '<value>',
);
$client->departments->list(
    new ListDepartmentsRequest([]),
);

```

```php
<?php

namespace Example;

use Awardspring\AwardspringApiClient;
use Awardspring\ReviewGroups\Requests\ListReviewGroupsRequest;

$client = new AwardspringApiClient(
    apiKey: '<value>',
);
$client->reviewGroups->list(
    new ListReviewGroupsRequest([
        'awardCycleId' => 'award_cycle_id',
    ]),
);

```

```php
<?php

namespace Example;

use Awardspring\AwardspringApiClient;
use Awardspring\ReviewerAssignments\Requests\ListReviewerAssignmentsRequest;

$client = new AwardspringApiClient(
    apiKey: '<value>',
);
$client->reviewerAssignments->list(
    new ListReviewerAssignmentsRequest([]),
);

```

```php
<?php

namespace Example;

use Awardspring\AwardspringApiClient;

$client = new AwardspringApiClient(
    apiKey: '<value>',
);
$client->reviewerAssignments->getJob(
    'job_id',
);

```

```php
<?php

namespace Example;

use Awardspring\AwardspringApiClient;
use Awardspring\ReviewerAssignments\Requests\ListJobRowsReviewerAssignmentsRequest;

$client = new AwardspringApiClient(
    apiKey: '<value>',
);
$client->reviewerAssignments->listJobRows(
    new ListJobRowsReviewerAssignmentsRequest([]),
);

```

```php
<?php

namespace Example;

use Awardspring\AwardspringApiClient;
use Awardspring\ReviewerAssignments\Requests\ListProgressReviewerAssignmentsRequest;

$client = new AwardspringApiClient(
    apiKey: '<value>',
);
$client->reviewerAssignments->listProgress(
    new ListProgressReviewerAssignmentsRequest([]),
);

```

```php
<?php

namespace Example;

use Awardspring\AwardspringApiClient;
use Awardspring\Donors\Requests\CreateDonorV1Request;

$client = new AwardspringApiClient(
    apiKey: '<value>',
);
$client->donors->create(
    new CreateDonorV1Request([]),
);

```

```php
<?php

namespace Example;

use Awardspring\AwardspringApiClient;
use Awardspring\Donors\Requests\UpdateDonorV1Request;

$client = new AwardspringApiClient(
    apiKey: '<value>',
);
$client->donors->update(
    'id',
    new UpdateDonorV1Request([]),
);

```

```php
<?php

namespace Example;

use Awardspring\AwardspringApiClient;
use Awardspring\Donors\Requests\UpdateDonorNotesV1Request;

$client = new AwardspringApiClient(
    apiKey: '<value>',
);
$client->donors->updateNotes(
    'id',
    new UpdateDonorNotesV1Request([]),
);

```

```php
<?php

namespace Example;

use Awardspring\AwardspringApiClient;
use Awardspring\DonorActivities\Requests\CreateDonorActivityV1Request;

$client = new AwardspringApiClient(
    apiKey: '<value>',
);
$client->donorActivities->create(
    'donorId',
    new CreateDonorActivityV1Request([]),
);

```

```php
<?php

namespace Example;

use Awardspring\AwardspringApiClient;
use Awardspring\Gifts\Requests\CreateGiftV1Request;

$client = new AwardspringApiClient(
    apiKey: '<value>',
);
$client->gifts->create(
    new CreateGiftV1Request([]),
);

```

```php
<?php

namespace Example;

use Awardspring\AwardspringApiClient;
use Awardspring\Gifts\Requests\UpdateGiftV1Request;

$client = new AwardspringApiClient(
    apiKey: '<value>',
);
$client->gifts->update(
    'id',
    new UpdateGiftV1Request([]),
);

```

```php
<?php

namespace Example;

use Awardspring\AwardspringApiClient;
use Awardspring\Scholarships\Requests\CreateScholarshipV1Request;

$client = new AwardspringApiClient(
    apiKey: '<value>',
);
$client->scholarships->create(
    new CreateScholarshipV1Request([]),
);

```

```php
<?php

namespace Example;

use Awardspring\AwardspringApiClient;
use Awardspring\Scholarships\Requests\UpdateScholarshipV1Request;

$client = new AwardspringApiClient(
    apiKey: '<value>',
);
$client->scholarships->update(
    'scholarshipId',
    new UpdateScholarshipV1Request([]),
);

```

```php
<?php

namespace Example;

use Awardspring\AwardspringApiClient;
use Awardspring\Departments\Requests\CreateDepartmentV1Request;

$client = new AwardspringApiClient(
    apiKey: '<value>',
);
$client->departments->create(
    new CreateDepartmentV1Request([]),
);

```

```php
<?php

namespace Example;

use Awardspring\AwardspringApiClient;
use Awardspring\Students\Requests\CreateStudentV1Request;

$client = new AwardspringApiClient(
    apiKey: '<value>',
);
$client->students->create(
    new CreateStudentV1Request([]),
);

```

```php
<?php

namespace Example;

use Awardspring\AwardspringApiClient;
use Awardspring\StudentImports\Requests\CreateStudentImportsRequest;
use Awardspring\Utils\File;

$client = new AwardspringApiClient(
    apiKey: '<value>',
);
$client->studentImports->create(
    new CreateStudentImportsRequest([
        'file' => File::createFromString("example_file", "example_file"),
    ]),
);

```

```php
<?php

namespace Example;

use Awardspring\AwardspringApiClient;
use Awardspring\Students\Requests\UpdateStudentV1Request;

$client = new AwardspringApiClient(
    apiKey: '<value>',
);
$client->students->update(
    'id',
    new UpdateStudentV1Request([]),
);

```

```php
<?php

namespace Example;

use Awardspring\AwardspringApiClient;
use Awardspring\Reviewers\Requests\CreateReviewerV1Request;

$client = new AwardspringApiClient(
    apiKey: '<value>',
);
$client->reviewers->create(
    new CreateReviewerV1Request([]),
);

```

```php
<?php

namespace Example;

use Awardspring\AwardspringApiClient;

$client = new AwardspringApiClient(
    apiKey: '<value>',
);
$client->people->archive(
    'id',
);

```

```php
<?php

namespace Example;

use Awardspring\AwardspringApiClient;

$client = new AwardspringApiClient(
    apiKey: '<value>',
);
$client->people->restore(
    'id',
);

```

```php
<?php

namespace Example;

use Awardspring\AwardspringApiClient;
use Awardspring\ReviewerAssignments\Requests\ChangeReviewerAssignmentsV1Request;

$client = new AwardspringApiClient(
    apiKey: '<value>',
);
$client->reviewerAssignments->change(
    new ChangeReviewerAssignmentsV1Request([]),
);

```

## Environments

This SDK allows you to configure different environments for API requests.

```php
The SDK defaults to the `UnitedStates` environment. To use a different environment, pass it to the client constructor:

```php
use Awardspring\AwardspringApiClient;
use Awardspring\Environments;

$client = new AwardspringApiClient(
    token: '<YOUR_TOKEN>',
    options: [
        'baseUrl' => Environments::Staging->value
    ]
);
```

Available environments:
- `Environments::UnitedStates`
- `Environments::Canada`
```

## Exception Handling

When the API returns a non-success status code (4xx or 5xx response), an exception will be thrown.

```php
use Awardspring\Exceptions\AwardspringApiException;
use Awardspring\Exceptions\AwardspringException;

try {
    $response = $client->donors->list(...);
} catch (AwardspringApiException $e) {
    echo 'API Exception occurred: ' . $e->getMessage() . "\n";
    echo 'Status Code: ' . $e->getCode() . "\n";
    echo 'Response Body: ' . $e->getBody() . "\n";
    // Optionally, rethrow the exception or handle accordingly.
}
```

## Pagination

List endpoints return a `Pager<T>` which lets you loop over all items and the SDK will automatically make multiple HTTP requests for you.

```php
use Awardspring\AwardspringApiClient;

$client = new AwardspringApiClient(
    '<YOUR_TOKEN>',
    ['baseUrl' => 'https://api.example.com'],
);

$items = $client->applications->list(['limit' => 10]);

foreach ($items as $item) {
    var_dump($item);
}
```
You can also iterate page-by-page:

```php
foreach ($items->getPages() as $page) {
    foreach ($page->getItems() as $pageItem) {
        var_dump($pageItem);
    }
}
```


## Advanced

### Custom Client

This SDK is built to work with any HTTP client that implements the [PSR-18](https://www.php-fig.org/psr/psr-18/) `ClientInterface`.
By default, if no client is provided, the SDK will use `php-http/discovery` to find an installed HTTP client.
However, you can pass your own client that adheres to `ClientInterface`:

```php
use Awardspring\AwardspringApiClient;

// Pass any PSR-18 compatible HTTP client implementation.
// For example, using Guzzle:
$customClient = new \GuzzleHttp\Client([
    'timeout' => 5.0,
]);

$client = new AwardspringApiClient(options: [
    'client' => $customClient
]);

// Or using Symfony HttpClient:
// $customClient = (new \Symfony\Component\HttpClient\Psr18Client())
//     ->withOptions(['timeout' => 5.0]);
//
// $client = new AwardspringApiClient(options: [
//     'client' => $customClient
// ]);
```

### Retries

The SDK is instrumented with automatic retries with exponential backoff. A request will be retried as long
as the request is deemed retryable and the number of retry attempts has not grown larger than the configured
retry limit (default: 2).

A request is deemed retryable when any of the following HTTP status codes is returned:

- [408](https://developer.mozilla.org/en-US/docs/Web/HTTP/Status/408) (Timeout)
- [429](https://developer.mozilla.org/en-US/docs/Web/HTTP/Status/429) (Too Many Requests)
- [5XX](https://developer.mozilla.org/en-US/docs/Web/HTTP/Status#server_error_responses) (Internal Server Error)

The `retryStatusCodes` configuration controls which [5XX](https://developer.mozilla.org/en-US/docs/Web/HTTP/Status#server_error_responses) status codes are retried:

- `legacy` (default): Retries `408`, `429`, and all `>= 500`
- `recommended`: Retries `408`, `429`, `502`, `503`, `504` only (excludes `500 Internal Server Error` to avoid retrying non-idempotent failures)

Use the `maxRetries` request option to configure this behavior.

```php
$response = $client->donors->list(
    ...,
    options: [
        'maxRetries' => 0 // Override maxRetries at the request level
    ]
);
```

### Timeouts

The SDK defaults to a 30 second timeout. Use the `timeout` option to configure this behavior.

```php
$response = $client->donors->list(
    ...,
    options: [
        'timeout' => 3.0 // Override timeout at the request level
    ]
);
```

## Contributing

While we value open-source contributions to this SDK, this library is generated programmatically.
Additions made directly to this library would have to be moved over to our generation code,
otherwise they would be overwritten upon the next generated release. Feel free to open a PR as
a proof of concept, but know that we will not be able to merge it as-is. We suggest opening
an issue first to discuss with us!

On the other hand, contributions to the README are always very welcome!
