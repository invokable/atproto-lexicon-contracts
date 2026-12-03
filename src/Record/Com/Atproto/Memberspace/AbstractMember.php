<?php

/**
 * GENERATED CODE.
 */

declare(strict_types=1);

namespace Revolution\AtProto\Lexicon\Record\Com\Atproto\Memberspace;

use Revolution\AtProto\Lexicon\Attributes\Required;

/**
 * A published entry in a space's member list, keyed by the member's DID. Only authoritative in the space authority's repo.
 */
#[Required(['read', 'write'])]
abstract class AbstractMember
{
    public const NSID = 'com.atproto.memberspace.member';

    protected bool $read;

    protected bool $write;
}
