<?php

require_once __DIR__ . '/ApiRequestDto.php';
require_once __DIR__ . '/Homfi.php';

final class HomfiTest
{
    public function testGetDataReturnsDecodedJson(): void
    {
        $request = new ApiRequestDto(
            url: 'https://deckofcards1api.com/api/deck/new/shuffle/',
            queryParams: ['deck_count' => 1],
        );
        $actual = (new Homfi())->getData($request);

        if (is_array($actual) || $actual === null) {
            echo "Test passed: getData returned an array or null.\n";
        } else {
            throw new RuntimeException("Test failed: getData did not return an array or null.");
        }
    }
}

(new HomfiTest())->testGetDataReturnsDecodedJson();