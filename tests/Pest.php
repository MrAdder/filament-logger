<?php

use Illuminate\Support\Facades\Gate;
use MrAdder\FilamentLogger\Tests\Fixtures\Models\TestUser;
use MrAdder\FilamentLogger\Tests\TestCase;

// Laravel's shipped database config still touches deprecated PDO mysql constants on PHP 8.4
// during Testbench boot, even though this package uses sqlite in tests.
error_reporting(E_ALL & ~E_DEPRECATED & ~E_USER_DEPRECATED);

uses(TestCase::class)->in(__DIR__);

/**
 * Sign in as someone who may see stored values, and so may search them.
 */
function actingAsSensitiveDataViewer(): void
{
    Gate::define('viewSensitiveData', fn (): bool => true);

    test()->actingAs(TestUser::create(['name' => 'Reviewer', 'email' => 'reviewer@example.test']));
}
