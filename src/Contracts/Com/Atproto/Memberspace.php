<?php

/**
 * GENERATED CODE.
 */

declare(strict_types=1);

namespace Revolution\AtProto\Lexicon\Contracts\Com\Atproto;

use Revolution\AtProto\Lexicon\Attributes\Format;
use Revolution\AtProto\Lexicon\Attributes\Get;
use Revolution\AtProto\Lexicon\Attributes\NSID;
use Revolution\AtProto\Lexicon\Attributes\Post;
use Revolution\AtProto\Lexicon\Attributes\Ref;

interface Memberspace
{
    public const listMembers = 'com.atproto.memberspace.listMembers';
    public const putMembers = 'com.atproto.memberspace.putMembers';
    public const removeMembers = 'com.atproto.memberspace.removeMembers';

    /**
     * List the members of a space with a memberspace policy. Requires auth as the space authority, implemented by PDS.
     *
     * @return array{cursor: string, members: array{did: string, read: bool, write: bool}[]}
     *
     * @link https://docs.bsky.app/docs/api/com-atproto-memberspace-list-members
     */
    #[Get, NSID(self::listMembers)]
    public function listMembers(#[Format('space-ref')] string $space, ?int $limit = 100, ?string $cursor = null);

    /**
     * Add members to a space, or update existing members' access, in a single commit. Requires auth as the space authority, implemented by PDS.
     *
     * @link https://docs.bsky.app/docs/api/com-atproto-memberspace-put-members
     */
    #[Post, NSID(self::putMembers)]
    public function putMembers(#[Format('space-ref')] string $space, #[Ref('com.atproto.memberspace.defs#member')] array $members);

    /**
     * Remove members from a space in a single commit. DIDs that are not members are ignored. Requires auth as the space authority, implemented by PDS.
     *
     * @link https://docs.bsky.app/docs/api/com-atproto-memberspace-remove-members
     */
    #[Post, NSID(self::removeMembers)]
    public function removeMembers(#[Format('space-ref')] string $space, #[Format('did')] array $dids);
}
