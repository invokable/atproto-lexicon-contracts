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
use Revolution\AtProto\Lexicon\Attributes\Union;

interface Space
{
    public const applyWrites = 'com.atproto.space.applyWrites';
    public const authorizeSpaceSync = 'com.atproto.space.authorizeSpaceSync';
    public const clearRecords = 'com.atproto.space.clearRecords';
    public const confirmRegistration = 'com.atproto.space.confirmRegistration';
    public const createRecord = 'com.atproto.space.createRecord';
    public const createSpace = 'com.atproto.space.createSpace';
    public const deleteRecord = 'com.atproto.space.deleteRecord';
    public const deleteSpace = 'com.atproto.space.deleteSpace';
    public const exportSpaceMeta = 'com.atproto.space.exportSpaceMeta';
    public const getBlob = 'com.atproto.space.getBlob';
    public const getDelegationToken = 'com.atproto.space.getDelegationToken';
    public const getLatestCommit = 'com.atproto.space.getLatestCommit';
    public const getRecord = 'com.atproto.space.getRecord';
    public const getRepo = 'com.atproto.space.getRepo';
    public const getSpace = 'com.atproto.space.getSpace';
    public const importRepo = 'com.atproto.space.importRepo';
    public const importSpaceMeta = 'com.atproto.space.importSpaceMeta';
    public const listBlobs = 'com.atproto.space.listBlobs';
    public const listRecords = 'com.atproto.space.listRecords';
    public const listRepoOps = 'com.atproto.space.listRepoOps';
    public const listSpaces = 'com.atproto.space.listSpaces';
    public const listWriters = 'com.atproto.space.listWriters';
    public const notifyCredentialsRevoked = 'com.atproto.space.notifyCredentialsRevoked';
    public const notifyRepoUpdate = 'com.atproto.space.notifyRepoUpdate';
    public const notifySpaceUpdate = 'com.atproto.space.notifySpaceUpdate';
    public const putRecord = 'com.atproto.space.putRecord';
    public const removeWriter = 'com.atproto.space.removeWriter';
    public const updateSpace = 'com.atproto.space.updateSpace';

    /**
     * Apply a batch transaction of creates, updates, and deletes to a space repo. Requires auth, implemented by PDS.
     *
     * @return array{results: array}
     *
     * @link https://docs.bsky.app/docs/api/com-atproto-space-apply-writes
     */
    #[Post, NSID(self::applyWrites)]
    public function applyWrites(#[Format('space-ref')] string $space, #[Format('did')] string $repo, #[Union(['com.atproto.space.applyWrites#create', 'com.atproto.space.applyWrites#update', 'com.atproto.space.applyWrites#delete'])] array $writes, ?bool $validate = null);

    /**
     * Authorize syncing a space, returning a new credential for reading data across it and the space's current revision, and optionally registering for notifications of updates to it. Depending on the space's policy, a delegation token and/or client attestation may be required. Implemented by the space host.
     *
     * @return array{credential: string, spaceRev: string}
     *
     * @link https://docs.bsky.app/docs/api/com-atproto-space-authorize-space-sync
     */
    #[Post, NSID(self::authorizeSpaceSync)]
    public function authorizeSpaceSync(#[Format('space-ref')] string $space, string $credentialKey, ?string $delegationToken = null, ?string $clientAttestation = null, #[Ref('com.atproto.space.authorizeSpaceSync#notify')] ?array $notify = null);

    /**
     * Delete all records in the authenticated account's space repo. In the space authority's repo, records published from the space's configuration (such as its policy) are kept. Requires auth, implemented by PDS.
     *
     * @link https://docs.bsky.app/docs/api/com-atproto-space-clear-records
     */
    #[Post, NSID(self::clearRecords)]
    public function clearRecords(#[Format('space-ref')] string $space, #[Format('did')] string $repo);

    /**
     * Confirm a new notification registration. Called by the space host on an endpoint passed to authorizeSpaceSync, before registering it. The syncing service checks that it issued the token for the space, and echoes back the challenge.
     *
     * @return array{challenge: string}
     *
     * @link https://docs.bsky.app/docs/api/com-atproto-space-confirm-registration
     */
    #[Post, NSID(self::confirmRegistration)]
    public function confirmRegistration(#[Format('space-ref')] string $space, string $token, string $challenge);

    /**
     * Create a single new record in a space repo. Requires auth, implemented by PDS.
     *
     * @return array{uri: string, cid: string, validationStatus: string}
     *
     * @link https://docs.bsky.app/docs/api/com-atproto-space-create-record
     */
    #[Post, NSID(self::createRecord)]
    public function createRecord(#[Format('space-ref')] string $space, #[Format('did')] string $repo, #[Format('nsid')] string $collection, mixed $record, #[Format('record-key')] ?string $rkey = null, ?bool $validate = null);

    /**
     * Create a new space, with the authenticated account as its authority. Requires auth, implemented by PDS.
     *
     * @return array{space: string}
     *
     * @link https://docs.bsky.app/docs/api/com-atproto-space-create-space
     */
    #[Post, NSID(self::createSpace)]
    public function createSpace(#[Format('nsid')] string $spaceType, #[Union(['com.atproto.personalspace.policy', 'com.atproto.memberspace.policy', 'com.atproto.managedspace.policy'])] array $policy, #[Format('record-key')] ?string $skey = null);

    /**
     * Delete a record from a space repo, or ensure it doesn't exist. Requires auth, implemented by PDS.
     *
     * @link https://docs.bsky.app/docs/api/com-atproto-space-delete-record
     */
    #[Post, NSID(self::deleteRecord)]
    public function deleteRecord(#[Format('space-ref')] string $space, #[Format('did')] string $repo, #[Format('nsid')] string $collection, #[Format('record-key')] string $rkey);

    /**
     * Delete a space, along with the authority's space repo. Requires auth as the space authority, implemented by PDS.
     *
     * @link https://docs.bsky.app/docs/api/com-atproto-space-delete-space
     */
    #[Post, NSID(self::deleteSpace)]
    public function deleteSpace(#[Format('space-ref')] string $space);

    /**
     * Export a space's state, such as its policy and member list, as a STAR file for account migration. Requires auth as the space authority, implemented by PDS.
     *
     * @link https://docs.bsky.app/docs/api/com-atproto-space-export-space-meta
     */
    #[Get, NSID(self::exportSpaceMeta)]
    public function exportSpaceMeta(#[Format('space-ref')] string $space);

    /**
     * Get a blob referenced by a record in a space repo. Returns the full blob as originally uploaded. Requires auth as the repo's account or with a space credential; implemented by PDS.
     *
     * @link https://docs.bsky.app/docs/api/com-atproto-space-get-blob
     */
    #[Get, NSID(self::getBlob)]
    public function getBlob(#[Format('space-ref')] string $space, #[Format('did')] string $repo, #[Format('cid')] string $cid);

    /**
     * Get a delegation token for a space, to exchange with the space host for a space credential. Requires auth, implemented by PDS.
     *
     * @return array{token: string}
     *
     * @link https://docs.bsky.app/docs/api/com-atproto-space-get-delegation-token
     */
    #[Get, NSID(self::getDelegationToken)]
    public function getDelegationToken(#[Format('space-ref')] string $space);

    /**
     * Get the current commit of a space repo. Responses are authenticated with a MAC. Requires auth as the repo's account or with a space credential; implemented by PDS.
     *
     * @return array{commit: array{ver: int, repo: string, space: string, rev: string, data: mixed}}
     *
     * @link https://docs.bsky.app/docs/api/com-atproto-space-get-latest-commit
     */
    #[Get, NSID(self::getLatestCommit)]
    public function getLatestCommit(#[Format('space-ref')] string $space, #[Format('did')] string $repo);

    /**
     * Get a single record from a space repo. Responses are authenticated with a MAC. Requires auth as the repo's account or with a space credential; implemented by PDS.
     *
     * @return array{uri: string, cid: string, value: mixed}
     *
     * @link https://docs.bsky.app/docs/api/com-atproto-space-get-record
     */
    #[Get, NSID(self::getRecord)]
    public function getRecord(#[Format('space-ref')] string $space, #[Format('did')] string $repo, #[Format('nsid')] string $collection, #[Format('record-key')] string $rkey);

    /**
     * Download a space repo as a STAR file. Responses are authenticated with a MAC. Requires auth as the repo's account or with a space credential; implemented by PDS.
     *
     * @link https://docs.bsky.app/docs/api/com-atproto-space-get-repo
     */
    #[Get, NSID(self::getRepo)]
    public function getRepo(#[Format('space-ref')] string $space, #[Format('did')] string $repo);

    /**
     * Get a space and its policy. Requires auth as the space authority, implemented by PDS.
     *
     * @return array{space: string, policy: array}
     *
     * @link https://docs.bsky.app/docs/api/com-atproto-space-get-space
     */
    #[Get, NSID(self::getSpace)]
    public function getSpace(#[Format('space-ref')] string $space);

    /**
     * Import the authenticated account's space repo from a STAR file, for account migration. If the account is the space's authority, the space must first be imported with importSpaceMeta. Requires auth, implemented by PDS.
     *
     * @link https://docs.bsky.app/docs/api/com-atproto-space-import-repo
     */
    #[Post, NSID(self::importRepo)]
    public function importRepo();

    /**
     * Import a space's state from an archive produced by exportSpaceMeta, for account migration. Must be called before importing the authority's space repo with importRepo. Requires auth as the space authority, implemented by PDS.
     *
     * @link https://docs.bsky.app/docs/api/com-atproto-space-import-space-meta
     */
    #[Post, NSID(self::importSpaceMeta)]
    public function importSpaceMeta();

    /**
     * List blob CIDs referenced by records in a space repo. Requires auth as the repo's account or with a space credential; implemented by PDS.
     *
     * @return array{cursor: string, cids: array}
     *
     * @link https://docs.bsky.app/docs/api/com-atproto-space-list-blobs
     */
    #[Get, NSID(self::listBlobs)]
    public function listBlobs(#[Format('space-ref')] string $space, #[Format('did')] string $repo, ?int $limit = 500, ?string $cursor = null);

    /**
     * List records in a space repo, optionally filtered by collection. Requires auth as the repo's account or with a space credential; implemented by PDS.
     *
     * @return array{cursor: string, records: array{collection: string, rkey: string, cid: string, value: mixed}[]}
     *
     * @link https://docs.bsky.app/docs/api/com-atproto-space-list-records
     */
    #[Get, NSID(self::listRecords)]
    public function listRecords(#[Format('space-ref')] string $space, #[Format('did')] string $repo, #[Format('nsid')] ?string $collection = null, ?int $limit = 50, ?string $cursor = null, ?bool $excludeValues = null);

    /**
     * List operations on a space repo after a given revision. Used for incremental sync. Hosts may truncate the log, so use getRepo for a full sync. Responses are authenticated with a MAC. Requires auth as the repo's account or with a space credential; implemented by PDS.
     *
     * @return array{ops: array{rev: string, collection: string, rkey: string, cid: string, prev: string, value: mixed}[], commit: array{ver: int, repo: string, space: string, rev: string, data: mixed}, cursor: string}
     *
     * @link https://docs.bsky.app/docs/api/com-atproto-space-list-repo-ops
     */
    #[Get, NSID(self::listRepoOps)]
    public function listRepoOps(#[Format('space-ref')] string $space, #[Format('did')] string $repo, #[Format('tid')] ?string $since = null, ?int $limit = 100, ?string $cursor = null, ?bool $excludeValues = null);

    /**
     * List spaces that the authenticated account has written to or is the authority for. Requires auth, implemented by PDS.
     *
     * @return array{cursor: string, spaces: array{space: string, repoRev: string, data: mixed, spaceRev: string}[]}
     *
     * @link https://docs.bsky.app/docs/api/com-atproto-space-list-spaces
     */
    #[Get, NSID(self::listSpaces)]
    public function listSpaces(#[Format('did')] ?string $spaceDid = null, #[Format('nsid')] ?string $spaceType = null, ?int $limit = 50, ?string $cursor = null);

    /**
     * List the repos in a space's writer set, with the latest known state of each: its current revision, or its removal from the writer set. Requires a space credential, implemented by the space host.
     *
     * @return array{repos: array, cursor: string}
     *
     * @link https://docs.bsky.app/docs/api/com-atproto-space-list-writers
     */
    #[Get, NSID(self::listWriters)]
    public function listWriters(#[Format('space-ref')] string $space, ?int $limit = 100, ?string $cursor = null);

    /**
     * Notify a repo host that space credentials have been revoked. Sent by the space host. Requires service auth, implemented by PDS.
     *
     * @link https://docs.bsky.app/docs/api/com-atproto-space-notify-credentials-revoked
     */
    #[Post, NSID(self::notifyCredentialsRevoked)]
    public function notifyCredentialsRevoked(#[Format('space-ref')] string $space, array $credentials);

    /**
     * Notify the space host that a space repo has been updated. Sent by repo hosts, with service auth.
     *
     * @link https://docs.bsky.app/docs/api/com-atproto-space-notify-repo-update
     */
    #[Post, NSID(self::notifyRepoUpdate)]
    public function notifyRepoUpdate(#[Format('space-ref')] string $space, #[Format('did')] string $repo, #[Format('tid')] string $repoRev, $data);

    /**
     * Notify a syncing service of an update to a space. Sent by the space host to the notification endpoint registered through authorizeSpaceSync.
     *
     * @link https://docs.bsky.app/docs/api/com-atproto-space-notify-space-update
     */
    #[Post, NSID(self::notifySpaceUpdate)]
    public function notifySpaceUpdate(#[Format('space-ref')] string $space, string $token, #[Union(['com.atproto.space.defs#repoWrite', 'com.atproto.space.defs#repoRemoved', '#spaceDeleted', '#registrationExpired'])] array $update);

    /**
     * Write a record in a space repo, creating or updating it as needed. Requires auth, implemented by PDS.
     *
     * @return array{uri: string, cid: string, validationStatus: string}
     *
     * @link https://docs.bsky.app/docs/api/com-atproto-space-put-record
     */
    #[Post, NSID(self::putRecord)]
    public function putRecord(#[Format('space-ref')] string $space, #[Format('did')] string $repo, #[Format('nsid')] string $collection, #[Format('record-key')] string $rkey, mixed $record, ?bool $validate = null);

    /**
     * Remove an account from a space's writer set, as returned by listWriters. The removal is sent to registered syncers. The account is added back if it makes another authorized write to the space. Does nothing if the account is not in the writer set. Requires auth as the space authority, implemented by PDS.
     *
     * @link https://docs.bsky.app/docs/api/com-atproto-space-remove-writer
     */
    #[Post, NSID(self::removeWriter)]
    public function removeWriter(#[Format('space-ref')] string $space, #[Format('did')] string $repo);

    /**
     * Replace the policy of a space. Changing to a different policy type discards state held by the previous policy, such as a member list. Requires auth as the space authority, implemented by PDS.
     *
     * @link https://docs.bsky.app/docs/api/com-atproto-space-update-space
     */
    #[Post, NSID(self::updateSpace)]
    public function updateSpace(#[Format('space-ref')] string $space, #[Union(['com.atproto.personalspace.policy', 'com.atproto.memberspace.policy', 'com.atproto.managedspace.policy'])] array $policy);
}
