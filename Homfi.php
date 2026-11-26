<?php

require_once __DIR__ . '/ConnectionUtilities.php';
require_once __DIR__ . '/U.php';

class Homfi
{
    private const ATTEMPT_COUNT = 5;
    private const RETRY_DELAY_MICROSECONDS = 100_000;

    protected function curl(string $url): string|false
    {
        return ConnectionUtilities::curl($url);
    }

    public function getData(ApiRequestDto $request): ?array
    {
        $url = $request->url;

        if ($request->queryParams !== []) {
            $query = http_build_query($request->queryParams);
            if ($query !== '') {
                $separator = str_contains($url, '?') ? '&' : '?';
                $url .= $separator . $query;
            }
        }

        for ($attempt = 0; $attempt <= self::ATTEMPT_COUNT; $attempt++) {
            if ($attempt > 1) {
                U::countFailures(); 
            }

            try {
                $content = $this->curl($url);
            } catch (RuntimeException $e) {
                // $this->logger->error('cURL initialization failed: ' . $e->getMessage());
                $content = false;
            }
            
            if ($content === false) {
                if ($attempt === self::ATTEMPT_COUNT) {
                    // $logger->error('Maximum retry attempts reached. HTTP request failed.');
                    return null;
                }
            } else {
                try {
                    $data = json_decode($content, true, 512, JSON_THROW_ON_ERROR);
                } catch (JsonException $exception) {
                    // $logger->error('JSON decoding failed: ' . $exception->getMessage());
                    $data = null;
                }
                $data = json_decode($content, true);
                $success = is_array($data) && ($data['success'] ?? false) === true;

                if ($success || $attempt === self::ATTEMPT_COUNT) {
                    return is_array($data) ? $data : null;
                }
            }

            usleep(self::RETRY_DELAY_MICROSECONDS * $attempt
                + random_int(0, self::RETRY_DELAY_MICROSECONDS));
        }

        return null;
    }
}
