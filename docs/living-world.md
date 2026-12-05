# Living World 0.8

## Design

The six original rooms, 31 first endings, investigation tasks and archive remain intact. The optional bundle.living catalog adds 10 authored events: six aftermaths covering every ending and four independent two-character encounters. There are 38 authored variants. Physical traces, messages and optional responses are observable game content, not psychological judgments or actual notifications outside the game.

## State and clock

Campaign state gains optional living = {clock, pending, occurred, links}. No new schema version is needed. The logical clock advances once upon first entry to a room, first completion of a room, or explicit advance_world in the lobby with pending events. Re-entry, exploration, reading, responses, resets and alternate endings do not advance it. The canonical first ending determines the corresponding aftermath. Events schedule once when their prerequisite rooms have first endings; delay is 1–4 steps. No wall-clock progression or server daemon. GET projects the initial/migrated world without mutation. Older saves schedule eligible events from their current logical starting point without inventing timestamps or responses.

Two-character events maintain bounded rapport and coordination in a separate peer ledger. Outcome variants can apply different peer deltas. A later autonomous event selects its linked variant if its pair's coordination meets the authored threshold. Example: the office outcome changes Alex and Noor's subsequent organization of material. This is an authored rule-driven system, not a fully general multi-agent AI. Existing player/NPC psychological and learning ledgers are unchanged.

## Content contract

The catalog is a map of stable event IDs. Each event has title, after (list of prerequisite room IDs), delay, cast (one or two known character IDs), variants. An aftermath has source in after and one variant per terminal node of that room. Autonomous events have default and optionally linked variants, with linkThreshold for the latter. linkDelta is an optional map of rapport/coordination integer deltas in -20…20. Variant-level linkDelta overrides the event-level delta. A variant has message, dialogue (ordered actor/text lines from cast), scene (room, label, text, kind, x, y), and optional choices (ID → label, reply, optional replacement scene). Scene kinds: note, document, schedule, object. Position bounds 8–92%. Validation checks all references and coverage, choice IDs, bounds, and text.

## Actions and public state

advance_world: only lobby and pending events. read_world: event ID, only occurred events. reply_world: event ID and choice ID joined by colon, only lobby, previously read, at most one reply. All actions use existing CSRF and optimistic revision protection. Public world view includes clock, pending count, unread count, occurred messages (body/dialogue revealed upon reading), currently available responses, room changes and qualitative peer summaries. Raw peer scores, future event definitions and future choices are not exposed. The physical scene is observable even if the corresponding inbox message remains unread.

Scene updates are independent from original clues, preserving puzzle facts and previously collected evidence. New props use local SVGs and an accessible list under the scene; a reply can replace the corresponding prop. Replays preserve canonical world history. Optional replies update authored world objects without assigning the player a score. A player can ignore messages and leave every conversation. The entire campaign reset clears the world.

## Level Studio

The campaign tab exposes a structured JSON editor for the event catalog. The campaign preview uses the same inbox component and engine; room-only preview deliberately does not simulate the other rooms. Validated release export includes living; old custom bundles without living retain their previous functionality. Existing private drafts are not overwritten. Use a campaign preview to test event ordering.

## Verification

php tests/living.php checks all 31 consequences, repeated/replayed room isolation, stable reads, correct reply permissions, scene changes, both peer branches, legacy saves and bundles, invalid configuration and persistent storage. HTTP and browser tests cover game and Studio preview. No clinical inference, real-time background activity, free-text generative NPCs, or human playtest is implied.

The HTTP regression suite checks delayed messages, unread reply rejection, stale world revisions, physical trace updates, and rejection of duplicate replies.
