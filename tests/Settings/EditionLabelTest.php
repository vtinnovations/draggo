<?php

declare(strict_types=1);

namespace Vtinnovations\Draggo\Tests\Settings;

use Doctrine\DBAL\Connection;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\RequestStack;
use Vtinnovations\Draggo\Security\SealedPayload;
use Vtinnovations\Draggo\Settings\ActivationStore;
use Vtinnovations\Draggo\Settings\EditionProfile;
use Vtinnovations\Draggo\Settings\EditionResolver;
use Vtinnovations\Draggo\Settings\HostInventory;
use Vtinnovations\Draggo\Tests\Support\RecordFactory;
use Vtinnovations\Draggo\Tests\Support\TempDir;

/**
 * The package word the licence section prints: Free, Pro or Demo, and nothing
 * else.
 *
 * A demo is a TIME-LIMITED PRO, not a tier of its own: `license_package` still
 * carries `pro`, so the package string alone cannot tell the two apart and
 * `license_is_demo` is the only evidence there is. The registry writes that
 * flag only when the licence is a demo and never sends it as false, so every
 * other shape — absent, null, a string — means "not a demo" and must be read
 * that way without the record being refused over it.
 *
 * The flag's journey is covered end to end (signed bytes → store → resolver →
 * profile) wherever the record can actually entitle the installation. The
 * `free` and `demo` package strings cannot: Draggo::PACKAGES admits only `pro`,
 * so such a record is refused as REASON_PACKAGE long before a label is wanted.
 * Those rows are therefore asserted against the profile directly — the label
 * rule still has to hold if the accepted set ever widens, and a rule that is
 * only exercised where it can never fire is not a tested rule.
 *
 * Lang::t() falls back to the key when Contao is not booted, so the assertions
 * name the translation keys; the words themselves are pinned separately in
 * {@see testTheThreeWordsAreTranslatedInEveryShippedLocale()}.
 */
final class EditionLabelTest extends TestCase
{
    private const FREE = 'licence_package_free';
    private const PRO = 'licence_package_pro';
    private const DEMO = 'licence_package_demo';

    private string $projectDir;
    private RecordFactory $factory;

    protected function setUp(): void
    {
        if (!SealedPayload::cryptoAvailable()) {
            $this->markTestSkipped('ext-sodium is not available in this environment.');
        }

        $this->projectDir = sys_get_temp_dir().'/draggo-label-'.bin2hex(random_bytes(6));
        $this->factory = new RecordFactory();
    }

    protected function tearDown(): void
    {
        TempDir::remove($this->projectDir);
    }

    /**
     * A resolver over a real store, exactly as EditionResolverTest builds one.
     *
     * @return array{EditionResolver, ActivationStore}
     */
    private function resolver(): array
    {
        $store = new ActivationStore($this->projectDir);

        $connection = $this->createMock(Connection::class);
        $connection->method('fetchFirstColumn')->willReturn(['example.com']);

        $stack = new RequestStack();
        $stack->push(Request::create('https://example.com/contao'));

        $resolver = new EditionResolver($store, $this->factory->anchors(), new HostInventory($connection, $stack));

        return [$resolver, $store];
    }

    /**
     * Sign, store and evaluate one record.
     *
     * @param array<string, mixed> $overrides
     */
    private function profileFor(array $overrides = []): EditionProfile
    {
        [$resolver, $store] = $this->resolver();
        $pair = $this->factory->record($overrides);

        self::assertTrue($store->commit($pair['bytes'], $pair['seal']), 'The record was refused by the store.');

        return $resolver->profile();
    }

    /** An entitled profile built directly, for package strings no record can carry here. */
    private function entitled(string $package, bool $isDemo = false, bool $lifetime = false): EditionProfile
    {
        return EditionProfile::entitled(
            $package,
            'example.com',
            ['example.com'],
            1,
            7,
            null,
            null,
            $lifetime ? null : time() + 86400,
            $lifetime,
            time(),
            'DRG-TEST-0001',
            $isDemo,
        );
    }

    // ── the flag decides, end to end ────────────────────────────────

    public function testDemoFlagOnAProPackageReadsDemo(): void
    {
        $profile = $this->profileFor(['license_is_demo' => true]);

        self::assertTrue($profile->active, 'A demo is a Pro licence and must stay entitled.');
        self::assertSame('pro', $profile->package, 'The registry sends the paid code on a demo.');
        self::assertTrue($profile->isDemo);
        self::assertSame(self::DEMO, $profile->packageLabel());
    }

    public function testProWithoutTheFlagReadsPro(): void
    {
        $profile = $this->profileFor();

        self::assertTrue($profile->active);
        self::assertFalse($profile->isDemo);
        self::assertSame(self::PRO, $profile->packageLabel());
    }

    public function testARecordWithNoDemoKeyAtAllBehavesExactlyAsBefore(): void
    {
        $pair = $this->factory->record();
        self::assertStringNotContainsString('license_is_demo', $pair['bytes'], 'The baseline fixture must not carry the field.');

        $profile = $this->profileFor();

        // Everything the pre-change assertions covered, unchanged.
        self::assertTrue($profile->active);
        self::assertSame(EditionProfile::REASON_ACTIVE, $profile->reason);
        self::assertSame('pro', $profile->package);
        self::assertSame('example.com', $profile->matchedDomain);
        self::assertFalse($profile->isDemo, 'Absent means not a demo, permanently.');
        self::assertSame(self::PRO, $profile->packageLabel());
    }

    // ── nothing else may be read as evidence of a demo ──────────────

    public function testALifetimeProIsProAndNeverPrintsItsTerm(): void
    {
        // Lifetime means no expiry; the resolver refuses a record that says both.
        $profile = $this->profileFor(['license_lifetime' => true, 'license_expires_at' => null]);

        self::assertTrue($profile->active);
        self::assertTrue($profile->lifetime);
        self::assertSame(self::PRO, $profile->packageLabel());
        self::assertNotSame(self::DEMO, $profile->packageLabel());
    }

    public function testAnImminentExpiryIsStillProWithoutTheFlag(): void
    {
        // The shape of a five-day demo, minus the one thing that marks it.
        $profile = $this->profileFor(['license_expires_at' => time() + 5 * 86400]);

        self::assertTrue($profile->active);
        self::assertSame(self::PRO, $profile->packageLabel(), 'A near expiry is not evidence of a demo.');
    }

    public function testAFreeFallbackIsFreeAndNeverDemo(): void
    {
        // A lapsed paid licence re-issued as the free tier: the flag is dropped,
        // free_available is set. Neither makes it a demo.
        $profile = $this->entitled('free');

        self::assertFalse($profile->isDemo);
        self::assertSame(self::FREE, $profile->packageLabel());
        self::assertNotSame(self::DEMO, $profile->packageLabel());
    }

    public function testTheFreeAvailableFlagIsNotConsultedForTheLabel(): void
    {
        $profile = $this->profileFor(['free_available' => true]);

        self::assertSame(self::PRO, $profile->packageLabel(), 'A free-fallback flag says nothing about the package.');
    }

    // ── the older vocabulary, if a record ever carries it ───────────

    public function testAnExplicitDemoPackageStringReadsDemoWithoutTheFlag(): void
    {
        $profile = $this->entitled('demo');

        self::assertSame(self::DEMO, $profile->packageLabel());
    }

    public function testTheFlagWinsOverThePackageString(): void
    {
        self::assertSame(self::DEMO, $this->entitled('free', true)->packageLabel());
        self::assertSame(self::DEMO, $this->entitled('pro', true)->packageLabel());
    }

    // ── a malformed flag is tolerated, never fatal ──────────────────

    /**
     * @return iterable<string, array{mixed}>
     */
    public static function nonTrueFlags(): iterable
    {
        yield 'false' => [false];
        yield 'null' => [null];
        yield 'the string "yes"' => ['yes'];
        yield 'the string "true"' => ['true'];
        yield 'the integer 1' => [1];
        yield 'an array' => [['demo']];
    }

    #[\PHPUnit\Framework\Attributes\DataProvider('nonTrueFlags')]
    public function testAnythingButBooleanTrueFallsBackToThePackageString(mixed $value): void
    {
        $profile = $this->profileFor(['license_is_demo' => $value]);

        // Never rejected for carrying the field in a shape we did not expect.
        self::assertTrue($profile->active, 'The record must still be accepted.');
        self::assertFalse($profile->isDemo);
        self::assertSame(self::PRO, $profile->packageLabel());
    }

    // ── the three words, and only the three words ───────────────────

    public function testTheThreeWordsAreTranslatedInEveryShippedLocale(): void
    {
        $root = __DIR__.'/../..';
        $locales = array_map('basename', glob($root.'/contao/languages/*', GLOB_ONLYDIR) ?: []);

        self::assertNotEmpty($locales);

        foreach ($locales as $locale) {
            $file = (string) file_get_contents($root.'/contao/languages/'.$locale.'/draggo.php');

            foreach ([self::FREE, self::PRO, self::DEMO] as $key) {
                self::assertStringContainsString(
                    "['".$key."']",
                    $file,
                    sprintf('%s is missing from the %s language file.', $key, $locale),
                );
            }
        }
    }

    public function testTheRenderSiteNeitherShoutsNorPrintsTheRawPackage(): void
    {
        $callbacks = (string) file_get_contents(__DIR__.'/../../src/Dca/EditionCallbacks.php');

        self::assertStringContainsString('$profile->packageLabel()', $callbacks);
        self::assertStringNotContainsString('strtoupper($profile->package)', $callbacks);
        self::assertStringNotContainsString('strtoupper', $callbacks, 'A translated word must never be uppercased.');

        foreach (['Yearly', 'Lifetime', 'Perpetual', 'Trial', 'Subscription'] as $term) {
            self::assertStringNotContainsString($term, $callbacks, "$term is a term, not a package.");
        }
    }

    public function testTheLabelIsNotWiredIntoAnyGate(): void
    {
        // The flag exists for one row of one backend screen. If it ever reaches
        // allows()/allowsElement()/allowsStructure(), a demo stops being the
        // time-limited Pro the registry sold.
        $profile = $this->profileFor(['license_is_demo' => true]);

        foreach ([EditionProfile::CAP_EDITOR, EditionProfile::CAP_LIBRARY, EditionProfile::CAP_GLOBALS, EditionProfile::CAP_AI] as $cap) {
            self::assertTrue($profile->allows($cap), $cap);
        }

        self::assertTrue($profile->allowsElement('draggo_text'));
        self::assertTrue($profile->allowsStructure('1-1'));
    }
}
