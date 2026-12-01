<?php

declare(strict_types=1);

/*
 * Draggo
 *
 * Package: vtinnovations/draggo
 * Copyright: V&T Innovations Team
 * Licence: LGPL-3.0-or-later
 * Website: https://v-t.one
 */

namespace Vtinnovations\Draggo\Settings;

use Vtinnovations\Draggo\Draggo;
use Vtinnovations\Draggo\Security\SealedPayload;
use Vtinnovations\Draggo\Security\TrustAnchors;

/**
 * Turns the stored bytes into an {@see EditionProfile}.
 *
 * Verification order matters and is not negotiable:
 *
 *   1. the envelope's own signature — until that holds, the digest it carries
 *      is just an attacker-supplied string;
 *   2. the digest, against the EXACT stored bytes;
 *   3. the record's detached signature over its canonical form;
 *   4. only then, the semantic checks (schema, product, hosts, package, dates).
 *
 * Recomputing the digest over re-serialised JSON would defeat the whole
 * tripwire, so the raw bytes are carried through untouched.
 *
 * Every failure path returns an inactive profile. Nothing here can return an
 * entitled profile without a signature that verified against a pinned key.
 *
 * Authenticity and entitlement are kept strictly apart. "Did the registry issue
 * this?" is answered by {@see authenticate()}; "may this installation do
 * anything with it?" by {@see evaluate()}. A withdrawal is a fully authentic
 * record that answers the first question yes and the second no, and treating it
 * as a verification failure — the obvious mistake — would mean discarding it
 * and carrying on with the entitled record already on disk.
 */
final class EditionResolver
{
    /** Reject a record whose start date is absurdly far in the future. */
    private const MAX_SKEW = 86400;

    /** The two authoritative states the registry issues. */
    private const STATUS_VALID = 'valid';
    private const STATUS_REVOKED = 'revoked';

    /**
     * How long a record may run on the strength of one verification, and how
     * much longer it may keep running while re-verification is failing.
     *
     * These are the pull half of withdrawal, and the reason it cannot simply be
     * left to the push. A push can always be missed: the installation may be
     * offline, behind changed DNS, firewalled, or deliberately dropping our
     * requests — and an installation whose owner has just lost the licence is
     * exactly the one with a reason to do the last of those. Without a lease,
     * blocking one inbound route would make a withdrawn licence permanent.
     *
     * Used only as the fallback anchor. When the registry signs an explicit
     * `license_refresh_required_at` / `license_grace_until` those win, because
     * lease policy belongs to the issuer; until it does, the term is measured
     * from the signed `license_verified_at` the registry already stamps on
     * every record, so the deadline is still issuer-set and cannot be pushed
     * back from here.
     *
     * Deliberately generous. {@see \Vtinnovations\Draggo\Cron\EditionRefreshCron}
     * re-verifies daily and any success resets the clock, so reaching the
     * cutoff means roughly six weeks of unbroken failure. Taking a paying
     * customer's editor away over a long registry outage would be a worse bug
     * than the one this closes.
     */
    private const LEASE = 30 * 86400;
    private const GRACE = 14 * 86400;

    private ?EditionProfile $cache = null;

    public function __construct(
        private readonly ActivationStore $store,
        private readonly TrustAnchors $anchors,
        private readonly HostInventory $hosts,
    ) {
    }

    /**
     * The current entitlement. Cached per request — this is consulted on nearly
     * every element render.
     */
    public function profile(): EditionProfile
    {
        return $this->cache ??= $this->evaluate();
    }

    /** Drop the memoised profile after a state change. */
    public function forget(): void
    {
        $this->cache = null;
    }

    /**
     * Full cryptographic authentication of a record/envelope pair, independent
     * of any stored state. Reused by the activation transport, the inbound
     * updater and the store's own post-write revalidation, so all four paths
     * apply byte-for-byte the same rules.
     *
     * @param array<string, mixed> $seal
     *
     * @return object|null the decoded record, or null when anything fails
     */
    public function authenticate(string $bytes, array $seal): ?object
    {
        if (!SealedPayload::cryptoAvailable() || $this->anchors->isEmpty()) {
            return null;
        }

        $keyId = (string) ($seal['key_id'] ?? '');
        $algorithm = (string) ($seal['signature_algorithm'] ?? '');
        $signature = (string) ($seal['signature'] ?? '');
        $digest = (string) ($seal['license_md5'] ?? '');

        if ('' === $keyId || TrustAnchors::ALGORITHM !== $algorithm || '' === $signature || '' === $digest) {
            return null;
        }

        // 1. envelope signature, using the key the envelope names
        $key = $this->anchors->resolve($keyId, TrustAnchors::PURPOSE_ENVELOPE);

        if (null === $key) {
            return null;
        }

        $envelope = SealedPayload::decodeDocument((string) json_encode($seal, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
        $canonical = null !== $envelope ? SealedPayload::canonicalJson($envelope) : null;

        if (null === $canonical || !SealedPayload::verify($signature, $canonical, $key)) {
            return null;
        }

        // 2. exact-byte tripwire, now that the expected digest is authenticated
        if (!SealedPayload::matchesDigest($bytes, $digest)) {
            return null;
        }

        // 3. the record's own signature. The record names no key id, so it is
        //    tried against every currently usable record-purpose key.
        $record = SealedPayload::decodeDocument($bytes);

        if (null === $record) {
            return null;
        }

        $recordSignature = $record->signature ?? null;

        if (!\is_string($recordSignature) || '' === $recordSignature) {
            return null;
        }

        $recordCanonical = SealedPayload::canonicalJson($record);

        if (null === $recordCanonical) {
            return null;
        }

        foreach ($this->anchors->candidates(TrustAnchors::PURPOSE_RECORD) as $candidate) {
            if (SealedPayload::verify($recordSignature, $recordCanonical, $candidate)) {
                return $record;
            }
        }

        return null;
    }

    /**
     * Semantic acceptance of an authenticated record, independent of where it
     * came from. Returns null when the record is authentic but not acceptable
     * for this product (wrong project, wrong package, malformed host set).
     *
     * @return array{
     *     key: string, package: string, domains: list<string>, domain: string,
     *     maxDomains: int, version: int, issuedAt: int|null, startsAt: int|null,
     *     expiresAt: int|null, lifetime: bool, verifiedAt: int|null, status: string,
     *     refreshBy: int|null, graceUntil: int|null, isDemo: bool
     * }|null
     */
    public function accept(object $record): ?array
    {
        if (Draggo::SCHEMA !== ($record->schema_version ?? null)) {
            return null;
        }

        if (Draggo::PROJECT !== ($record->project ?? null) || Draggo::SLUG !== ($record->project_slug ?? null)) {
            return null;
        }

        $key = $record->license_key ?? null;

        if (!\is_string($key) || '' === trim($key)) {
            return null;
        }

        $domains = self::hostSet($record->license_domains ?? null);
        $domain = HostInventory::normalise($record->license_domain ?? null);
        $maxDomains = $record->license_max_domains ?? null;

        // A pre-upgrade record that predates the signed host set is rollback
        // material only. The fields are never invented locally.
        if (null === $domains || null === $domain || !\is_int($maxDomains)) {
            return null;
        }

        if ($maxDomains < 1) {
            return null;
        }

        $status = \is_string($record->validation_status ?? null) ? $record->validation_status : '';
        $member = \in_array($domain, $domains, true);

        // The operation host must belong to the signed set. The count is NOT
        // compared against the allowance: the registry deliberately lets
        // existing bindings survive a lowered allowance.
        //
        // A withdrawal inverts the rule, and that inversion is the whole point.
        // It names the host the licence is being taken away FROM, which the
        // registry has already removed from the set before signing — so
        // demanding membership would reject the one packet a domain transfer
        // exists to deliver, and the old installation would keep running on the
        // valid record already on its disk. The rule is not dropped, only
        // mirrored: a withdrawal that still listed its target would be claiming
        // and denying the same host at once, and is refused just as firmly.
        if (self::STATUS_REVOKED === $status ? $member : !$member) {
            return null;
        }

        $package = $record->license_package ?? null;

        if (!\is_string($package)) {
            return null;
        }

        $lifetime = $record->license_lifetime ?? null;
        $expiresAt = $record->license_expires_at ?? null;

        if (!\is_bool($lifetime) || (null !== $expiresAt && !\is_int($expiresAt))) {
            return null;
        }

        // Lifetime means no expiry; anything time-limited must say when.
        if ($lifetime ? null !== $expiresAt : null === $expiresAt) {
            return null;
        }

        $version = $record->license_version ?? null;

        if (!\is_int($version) || $version < 0) {
            return null;
        }

        return [
            'key' => trim($key),
            'package' => strtolower(trim($package)),
            'domains' => $domains,
            'domain' => $domain,
            'maxDomains' => $maxDomains,
            'version' => $version,
            'issuedAt' => \is_int($record->license_issued_at ?? null) ? $record->license_issued_at : null,
            'startsAt' => \is_int($record->license_starts_at ?? null) ? $record->license_starts_at : null,
            'expiresAt' => $expiresAt,
            'lifetime' => $lifetime,
            'verifiedAt' => \is_int($record->license_verified_at ?? null) ? $record->license_verified_at : null,
            'status' => $status,
            // Signed lease policy. Absent from the schema the registry emits
            // today, so they are read when present and never required — a
            // client that demanded them would refuse every record now in the
            // field. See self::LEASE for what stands in until they arrive.
            'refreshBy' => \is_int($record->license_refresh_required_at ?? null) ? $record->license_refresh_required_at : null,
            'graceUntil' => \is_int($record->license_grace_until ?? null) ? $record->license_grace_until : null,
            // A demo is a time-limited Pro: license_package still carries the
            // paid code, so this flag is the only thing that tells the two
            // apart. Written only when true and never sent as false, so it is
            // read as "exactly true", never required, and a missing, null or
            // non-boolean value means "not a demo". Display only — the record
            // is accepted or refused exactly as it was before.
            'isDemo' => true === ($record->license_is_demo ?? null),
        ];
    }

    /**
     * Whether an accepted record GRANTS entitlement rather than withdrawing it.
     *
     * The one place the difference is named, so no caller has to spell out a
     * status string and none can drift from the rule {@see accept()} applies to
     * the signed host set. Note what this is not: it says nothing about whether
     * the record is authentic — a withdrawal is every bit as authentic as a
     * grant — and nothing about whether THIS installation is entitled, which
     * only {@see profile()} decides.
     *
     * @param array{status: string} $accepted as returned by accept()
     */
    public static function isEntitling(array $accepted): bool
    {
        return self::STATUS_VALID === $accepted['status'];
    }

    /**
     * A signed host set must arrive canonical: unique, lexically sorted and
     * free of wildcards. It is validated as received, never sorted locally —
     * reordering it would change the bytes the signature covers.
     *
     * The empty set is legitimate and means the licence currently authorises no
     * host at all — what a withdrawal carries when the last domain was
     * released. It authorises nothing on its own: {@see accept()} still
     * requires a positive record to name a host inside the set, which an empty
     * set can never satisfy.
     *
     * @return list<string>|null
     */
    public static function hostSet(mixed $value): ?array
    {
        if (!\is_array($value) || !array_is_list($value)) {
            return null;
        }

        $out = [];

        foreach ($value as $entry) {
            if (!\is_string($entry) || str_contains($entry, '*')) {
                return null;
            }

            $host = HostInventory::normalise($entry);

            // Reject anything whose normalised form differs from what was
            // signed: the registry signs already-canonical names.
            if (null === $host || $host !== $entry) {
                return null;
            }

            $out[] = $host;
        }

        if ($out !== array_values(array_unique($out))) {
            return null;
        }

        $sorted = $out;
        sort($sorted, SORT_STRING);

        return $sorted === $out ? $out : null;
    }

    /**
     * The moment an unverified record stops being entitled, or null when the
     * record carries nothing to measure a term from.
     *
     * Signed policy wins outright when the registry sends it. Otherwise the
     * deadline is derived from the last verification the registry itself
     * stamped, which no local clock or setting can move forward.
     *
     * @param array{verifiedAt: int|null, issuedAt: int|null, refreshBy: int|null, graceUntil: int|null} $accepted
     */
    private static function graceCutoff(array $accepted): ?int
    {
        if (null !== $accepted['graceUntil']) {
            return $accepted['graceUntil'];
        }

        $refreshBy = $accepted['refreshBy'] ?? self::term($accepted);

        return null !== $refreshBy ? $refreshBy + self::GRACE : null;
    }

    /**
     * @param array{verifiedAt: int|null, issuedAt: int|null} $accepted
     */
    private static function term(array $accepted): ?int
    {
        $anchor = $accepted['verifiedAt'] ?? $accepted['issuedAt'];

        return null !== $anchor ? $anchor + self::LEASE : null;
    }

    /**
     * Read the store and decide. Split from profile() so tests can drive it
     * directly and so a state change can force a fresh decision.
     */
    private function evaluate(): EditionProfile
    {
        $stored = $this->store->read();

        if (null === $stored) {
            return EditionProfile::inactive(EditionProfile::REASON_NONE);
        }

        if (!SealedPayload::cryptoAvailable()) {
            return EditionProfile::inactive(EditionProfile::REASON_CRYPTO);
        }

        if ($this->anchors->isEmpty()) {
            // Reached the signature stage with nothing to verify against. This
            // is a deployment fault, never a reason to trust the record.
            return EditionProfile::inactive(EditionProfile::REASON_UNTRUSTED);
        }

        $record = $this->authenticate($stored['bytes'], $stored['seal']);

        if (null === $record) {
            return EditionProfile::inactive(EditionProfile::REASON_UNTRUSTED);
        }

        $accepted = $this->accept($record);

        if (null === $accepted) {
            // Authentic, but not a record this product can use. The stored key
            // is deliberately not surfaced from an unusable record.
            return EditionProfile::inactive(EditionProfile::REASON_MALFORMED);
        }

        $now = time();
        $refuse = static fn (string $reason): EditionProfile => EditionProfile::inactive(
            $reason,
            $accepted['package'],
            $accepted['domains'],
            $accepted['version'],
            $accepted['expiresAt'],
            $accepted['key'],
        );

        // The watermark, before anything else has a chance to say yes. A record
        // older than the highest one ever accepted here is stale by definition,
        // however well it is signed — this is what makes a withdrawal stick
        // when the previous, genuinely valid record is restored from a backup.
        if ($accepted['version'] < $this->store->floor($accepted['key'])) {
            return $refuse(EditionProfile::REASON_ROLLBACK);
        }

        // Pro-only: no trial, no free, no expired-Pro fallback. free_available
        // is not consulted, because no value of it can grant access here.
        if (!\in_array($accepted['package'], Draggo::PACKAGES, true)) {
            return $refuse(EditionProfile::REASON_PACKAGE);
        }

        // Only the two states the registry issues are understood. A withdrawal
        // is NOT rejected here: it is authentic and authoritative, and what it
        // means for this installation is decided by the host check below, which
        // is the same check an ordinary record faces. That is the entire trick.
        // A withdrawal states the licence's authorised set as it stands now, so
        // an instance that still serves one of those hosts stays entitled and
        // an instance that no longer serves any of them goes dark — which is
        // precisely right when one host of a multi-domain licence is released.
        if (!\in_array($accepted['status'], [self::STATUS_VALID, self::STATUS_REVOKED], true)) {
            return $refuse(EditionProfile::REASON_UNTRUSTED);
        }

        if (null !== $accepted['startsAt'] && $accepted['startsAt'] - self::MAX_SKEW > $now) {
            return $refuse(EditionProfile::REASON_PENDING);
        }

        if (!$accepted['lifetime'] && null !== $accepted['expiresAt'] && $accepted['expiresAt'] < $now) {
            return $refuse(EditionProfile::REASON_EXPIRED);
        }

        // Finally: does this installation actually own one of the signed hosts?
        $matched = $this->hosts->match($accepted['domains']);

        if (null === $matched) {
            return $refuse(
                self::STATUS_REVOKED === $accepted['status']
                    ? EditionProfile::REASON_REVOKED
                    : EditionProfile::REASON_DOMAIN,
            );
        }

        // Entitled on the record's own terms — but only for as long as the
        // registry's lease says so. Lifetime covers expiry, not re-verification:
        // a licence with no end date is still one the registry may withdraw,
        // and an installation that has stopped listening has to be able to run
        // out on its own.
        if (null !== ($cutoff = self::graceCutoff($accepted)) && $now > $cutoff) {
            return $refuse(EditionProfile::REASON_REFRESH);
        }

        return EditionProfile::entitled(
            $accepted['package'],
            $matched,
            $accepted['domains'],
            $accepted['maxDomains'],
            $accepted['version'],
            $accepted['issuedAt'],
            $accepted['startsAt'],
            $accepted['expiresAt'],
            $accepted['lifetime'],
            $accepted['verifiedAt'],
            $accepted['key'],
            $accepted['isDemo'],
        );
    }
}
