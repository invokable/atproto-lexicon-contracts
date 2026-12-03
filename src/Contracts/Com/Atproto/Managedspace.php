<?php

/**
 * GENERATED CODE.
 */

declare(strict_types=1);

namespace Revolution\AtProto\Lexicon\Contracts\Com\Atproto;

use Revolution\AtProto\Lexicon\Attributes\Format;
use Revolution\AtProto\Lexicon\Attributes\Get;
use Revolution\AtProto\Lexicon\Attributes\NSID;

interface Managedspace
{
    public const checkAccess = 'com.atproto.managedspace.checkAccess';

    /**
     * Check an account's read and write access to a managed space. Called by the space host, implemented by the space's managing app. Requires service auth.
     *
     * @return array{read: bool, write: bool}
     *
     * @link https://docs.bsky.app/docs/api/com-atproto-managedspace-check-access
     */
    #[Get, NSID(self::checkAccess)]
    public function checkAccess(#[Format('space-ref')] string $space, #[Format('did')] ?string $repo = null, #[Format('uri')] ?string $clientId = null);
}
