<?php

/**
 * GENERATED CODE.
 */

declare(strict_types=1);

namespace Revolution\AtProto\Lexicon\Union\Com\Atproto\Memberspace;

use Revolution\AtProto\Lexicon\Attributes\Format;
use Revolution\AtProto\Lexicon\Attributes\Required;

/**
 * Space policy that grants access based on a member list.
 */
#[Required([])]
abstract class AbstractPolicy
{
    public const NSID = 'com.atproto.memberspace.policy';

    /**
     * If true, anyone may read the space. Otherwise, only members with read access.
     */
    protected ?bool $publicRead = null;

    /**
     * If true, any account's writes are tracked in the writer set, except members without write access. Otherwise, only members with write access.
     */
    protected ?bool $publicWrite = null;

    /**
     * If set, only these apps (by OAuth client ID) may read the space.
     */
    #[Format('uri')]
    protected ?array $allowedApps = null;

    /**
     * Publish the policy as a com.atproto.space.policy record in the space.
     */
    protected ?bool $publishPolicy = null;

    /**
     * Publish the member list as com.atproto.memberspace.member records in the space.
     */
    protected ?bool $publishMembers = null;
}
