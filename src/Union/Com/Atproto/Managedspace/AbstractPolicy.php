<?php

/**
 * GENERATED CODE.
 */

declare(strict_types=1);

namespace Revolution\AtProto\Lexicon\Union\Com\Atproto\Managedspace;

use Revolution\AtProto\Lexicon\Attributes\Required;

/**
 * Space policy that delegates access decisions to an external app through checkAccess.
 */
#[Required(['managingApp'])]
abstract class AbstractPolicy
{
    public const NSID = 'com.atproto.managedspace.policy';

    /**
     * The `did#serviceId` reference of the managing app.
     */
    protected string $managingApp;

    /**
     * Publish the policy as a com.atproto.space.policy record in the space.
     */
    protected ?bool $publishPolicy = null;
}
