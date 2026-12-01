<?php

declare(strict_types=1);

namespace Vtinnovations\Draggo\Tests\Editor;

use Doctrine\DBAL\Connection;
use PHPUnit\Framework\TestCase;
use Vtinnovations\Draggo\Editor\ContentSynchronizer;

/**
 * Sorting gaps. A new element goes midway between the one it is dropped after
 * and the next one, but integers run out: between 255 and 256 there is nothing
 * left. The old code returned the rounded-down midpoint (255 — the value the
 * predecessor already has), so about ten inserts in a row into one column gave
 * several elements the same sorting, and every "ORDER BY sorting" in the bundle
 * then left their order to the database. midpointAfter() must say "no room"
 * instead, which is what makes the caller respace the container.
 */
final class ContentSortingTest extends TestCase
{
    /** @var array<string, array{int, int|false|null, int|null}> current, next, expected */
    private const GAPS = [
        'full step'            => [128, 256, 192],
        'one integer left'     => [254, 256, 255],
        'gap used up'          => [255, 256, null],
        'neighbours adjacent'  => [10, 11, null],
        'last element (null)'  => [512, null, 640],
        'last element (false)' => [512, false, 640],
    ];

    public function testMidpointAfter(): void
    {
        foreach (self::GAPS as $case => [$current, $next, $expected]) {
            self::assertSame($expected, $this->sync($current, $next)[0](7, 42, 'tl_article'), $case);
        }
    }

    public function testArticleMidpointAfter(): void
    {
        foreach (self::GAPS as $case => [$current, $next, $expected]) {
            self::assertSame($expected, $this->sync($current, $next)[1](3, 9), $case);
        }
    }

    /**
     * The midpoint is never the value the predecessor already holds, whatever
     * the two neighbours are — that equality is the bug this guards.
     */
    public function testMidpointIsNeverTheValueBefore(): void
    {
        for ($current = 0; $current < 400; ++$current) {
            foreach ([$current + 1, $current + 2, $current + 3, $current + 128] as $next) {
                $got = $this->sync($current, $next)[0](7, 42, 'tl_article');
                if ($got !== null) {
                    self::assertGreaterThan($current, $got, "after {$current}, before {$next}");
                    self::assertLessThan($next, $got, "after {$current}, before {$next}");
                }
            }
        }
    }

    /**
     * A ContentSynchronizer whose connection answers the two sorting queries
     * with $current then $next, and the two midpoint helpers bound to it.
     *
     * @param int|false|null $next
     *
     * @return array{\Closure(int, int, string): ?int, \Closure(int, int): ?int}
     */
    private function sync(int $current, $next): array
    {
        $connection = $this->createMock(Connection::class);
        $connection->method('fetchOne')->willReturnOnConsecutiveCalls($current, $next);

        $class = new \ReflectionClass(ContentSynchronizer::class);
        $instance = $class->newInstanceWithoutConstructor();
        $property = $class->getProperty('connection');
        $property->setAccessible(true);
        $property->setValue($instance, $connection);

        $bind = static function (string $name) use ($class, $instance): \Closure {
            $method = $class->getMethod($name);
            $method->setAccessible(true);

            return static fn (...$args): ?int => $method->invoke($instance, ...$args);
        };

        return [$bind('midpointAfter'), $bind('articleMidpointAfter')];
    }
}
