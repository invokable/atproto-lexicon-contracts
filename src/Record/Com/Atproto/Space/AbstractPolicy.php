<?php

/**
 * GENERATED CODE.
 */

declare(strict_types=1);

namespace Revolution\AtProto\Lexicon\Record\Com\Atproto\Space;

use Revolution\AtProto\Lexicon\Attributes\Required;
use Revolution\AtProto\Lexicon\Attributes\Union;

/**
 * A published copy of a space's policy. Only authoritative in the space authority's repo.
 */
#[Required(['policy'])]
abstract class AbstractPolicy
{
    public const NSID = 'com.atproto.space.policy';

    /**
     * PDSes must support all of the listed policies. Other space hosts may support only some of them, and any host may support policies beyond those listed.
     */
    #[Union(['com.atproto.personalspace.policy', 'com.atproto.memberspace.policy', 'com.atproto.managedspace.policy'])]
    protected array $policy;
}
