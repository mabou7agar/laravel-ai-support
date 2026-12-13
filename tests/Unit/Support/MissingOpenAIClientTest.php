<?php

declare(strict_types=1);

namespace LaravelAIEngine\Tests\Unit\Support;

use LaravelAIEngine\Support\OpenAI\MissingOpenAIClient;
use OpenAI\Contracts\ClientContract;
use PHPUnit\Framework\TestCase;
use ReflectionClass;
use RuntimeException;

final class MissingOpenAIClientTest extends TestCase
{
    public function test_all_resources_report_the_missing_key(): void
    {
        $client = new MissingOpenAIClient();

        foreach ((new ReflectionClass(ClientContract::class))->getMethods() as $resource) {
            try {
                $client->{$resource->getName()}();
            } catch (RuntimeException $exception) {
                self::assertStringContainsString('OpenAI API key is not configured.', $exception->getMessage());

                continue;
            }

            self::fail($resource->getName().' should reject calls without an API key.');
        }
    }
}
