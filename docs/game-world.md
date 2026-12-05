# Game World 0.4

## Campaign state v1

active (room id or null), global revision, rooms[id] = {state, baseline}, completed[id] = first ending (node, label), endings[id] = discovered ending map, discoveries[id] = unique clue ids, relationships[actor] = {state, rooms}. Room state keeps the 0.3 schemaVersion 2.

New users enter the lobby. Legacy office PHP session states are migrated on the first successful API call; open position and clues are preserved. Old history not available after session expiry is not reconstructed. All actions, including enter/lobby/reset/restart_campaign, are server-validated. Room IDs originate from the authored world manifest; dependency edges point to earlier rooms, preventing unlock cycles. Each room has four inspectable objects and one clue combination; all six rooms have 31 authored endings in total.

## Progression

office -> family and cafe; family -> apartment; cafe -> university; apartment + university -> party. A completed room is an outcome of an encounter, including an intentional exit. No behavioural score or optimal ending. First completion commits the relationship delta and unlocks doors. Replays can add discoveries and endings but cannot multiply the canonical relationship or replace the first ending. Returning to the lobby preserves an unfinished encounter. Reset clears the current room snapshot only; restart_campaign replaces all campaign state.

## Recurring characters

Alex: office and university. Sam: family and apartment. Noor: cafe and party. Stable profile is loaded from characters.php. New encounters initialize situational states from authored defaults and carry forward directed relationship credit, trust and exchange; initial strategy and subsequent reactions may vary. Each room snapshot retains a baseline; completion merges the change into the ledger rather than overwriting another encounter. The public chronicle displays past room and ending labels, never raw values.

## Persistence and security

Opaque random 32-byte cookie token, HttpOnly, SameSite=Lax, Secure on HTTPS, cookie path scoped to application; hashed filenames. Campaign JSON is stored behind a PHP early-exit envelope and Apache deny rules. Configure a non-web-accessible save directory via UNENTANGLED_SAVE_DIR in production. PHP file permissions and nginx rules are deployment-specific. File locks are sharded on the first hash byte; temporary files are renamed atomically. Stale global revisions return 409. PHP session CSRF token is independent of persistent cookie. The default file backend is intended for single-server deployment, not distributed storage.

Save data expires 90 days after the last successful change. The cleanup command in tests/purge-saves.php removes expired files; schedule it with the hosting provider. Reading a save does not extend its server-side lifetime. Reset replaces data with a fresh empty state; no analytics or player diagnostics. No account recovery or cross-device sync. Protect backups and keep runtime files outside version control.

## Verification

Run php tests/campaign.php for campaign graph, all endings, recurring relationships, replay isolation, migration, persistence and expiry. HTTP tests cover locked entry, CSRF, global revision conflict, cookie restoration in a fresh session and private paths. Chromium tests cover lobby, all six rooms, their new clue combinations, mobile view, suspension/resume, persistent cookie, campaign completion and reset. The party explicitly distinguishes a direct expression of loneliness from an indirect appeal; feelings alone do not identify intent. Human playtesting and Plesk configuration verification remain separate.

## 0.6 additions

First completion also commits bounded learned strategy estimates. A new room initializes from the actor's existing estimates; replays do not alter the canonical ledger. Campaign seeds derive stable per-room seeds. Existing saves without these optional fields remain compatible and initialize them on the next social action.
