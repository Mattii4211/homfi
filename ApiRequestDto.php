
<?php

final readonly class ApiRequestDto
{
    // very simple DTO class to hold the request data
    public function __construct(
        public string $url,
        public array $queryParams = [],
    ) {
    }
}
