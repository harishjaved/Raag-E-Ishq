<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Keep reservation fixtures inside normal booking hours regardless of when the suite runs.
        $this->travelTo(now('Asia/Kolkata')->setTime(12, 0));
    }
}
