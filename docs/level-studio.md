# Level Studio 0.5

## Setup on Plesk

PHP 8.1+, HTTPS, Apache/nginx private paths as in README. The editor is disabled unless UNENTANGLED_STUDIO_PASSWORD_HASH is configured in the PHP process environment or a local private app/studio-config.php provides a password hash. Generate a hash locally without placing the password in shell history, e.g.:

    read -rs -p "Studio password: " PASS; echo
    printf '%s' "$PASS" | php -r 'echo password_hash(stream_get_contents(STDIN), PASSWORD_DEFAULT), PHP_EOL;'
    unset PASS

Configure the printed hash in the PHP-FPM pool/environment through the hosting provider (literal dollar signs, no shell expansion). Alternatively copy app/studio-config.example.php to app/studio-config.php and enter the generated hash in password_hash. This local file is ignored by Git; keep app/ inaccessible through Apache and nginx. The environment value takes precedence. Open studio.php and log in. No default credential. Session lifetime: one hour of activity, separate studio session cookie; CSRF and a shared 15-attempt/10-minute limit. This shared limit intentionally protects a single-admin installation and can temporarily block legitimate login attempts. For internet-facing use, add hosting-level access controls, e.g. IP allowlist or VPN.

UNENTANGLED_STUDIO_DIR optionally points to a private, writable directory outside the document root; default app/storage/studio. The default inherits Apache deny rules. Protect app/ and storage with nginx rules as well. A shared draft is saved atomically with a revision; conflicts return 409. Invalid drafts can be downloaded locally, but server saves and release exports require validation. JSON imports are data only and validated before replacing the local editor state. No PHP, JS or SVG upload functionality.

## Workflow

1. Open a room, position objects, character anchor, talk and exit controls via pointer drag or numeric coordinates. Select existing SVG assets.
2. Select a dialog node in the graph, edit text, pose, strategy and choices, choose the next node, define clue prerequisites and signed interaction signals. Advanced reactions and variants use JSON fields.
3. Edit clues and puzzle dependencies. Modify shared motive values and other profile data. Schemas, norms, rules and strategies have structured JSON editors; raw whole-room/bundle editing is available.
4. Duplicate rooms or characters using unique IDs, or remove entries. Adjust campaign prerequisites and order. The same profile is shared by all rooms referencing its ID.
5. Validate. Checks include IDs, references, asset allowlist, bounds, profile and strategy conditions, clue dependency closure, all graph nodes reachable, terminal exit and actual engine traversal. Unused clues appear as warnings; conversational cycles are allowed. Validation is structural and deterministic, not a proof of psychological plausibility or exhaustive state-space exploration.
6. Start a room playtest or campaign playtest. Preview state and raw NPC debug values are accessible only to the authenticated editor session; production game state is unaffected.
7. Save a valid draft. Export JSON for backups or a validated release.

## Activation (explicit operator deployment)

The release button exports a validated data-only bundle. It does not overwrite Git or the running campaign. The operator can stage a release outside the webroot using:

    php tests/studio-release.php unentangled-release.json /private/content/release-05.json

The target directory already exists and is writable. The script refuses overwrites and invalid content. Configure UNENTANGLED_CONTENT_BUNDLE to the absolute path of this validated file in the PHP environment. Restart/reload PHP as required by the host. Release files reference existing assets; deploy any new vetted SVG assets through the normal repository workflow first. No remote asset URLs.

Each release content hash namespaces the normal file save backend, preventing old room/node IDs from being interpreted against incompatible content. Existing default campaign saves remain intact. Returning to the original content or identical release reopens the corresponding save namespace, subject to cookie and retention expiry. A new release starts a new campaign; cross-release migration is deliberately not automatic. Use a fresh browser session when staging or switching to avoid importing an old pre-0.4 session into a custom release. Purge expired saves for active and retired releases using the configured content path and cleanup CLI. Keep backups private.

## Scope

Version 0.5 provides a functional authoring and playtest tool with a reusable v1 bundle contract. It is not a full visual scripting engine: schema/reaction definitions and detail/debrief data use JSON, asset creation remains external, authored event tags feed the 0.3 engine, and automatic live publishing is intentionally excluded. Since 0.6 the dialog editor also exposes utility alternatives, weights, constraints, effects and optional NPC offers. A preview seed reproduces the same run with the same authored content and action history. The inspector displays candidate scores and private decision components. See dynamic-behaviour.md. No empirical validation of numerical profiles or simulated outcomes.

## 0.7 investigations

The puzzles tab supports authored challenge JSON, free comparisons and archive metadata; variant choiceLabels can be edited in dialog variant JSON. Preview uses the same puzzle component as the public game. See core-gameplay.md for the content contract. Existing drafts are not overwritten.

## 0.8 living world

Edit the event catalog in the campaign tab (structured JSON). Each aftermath requires a variant for every ending of its source room. Independent events may branch on peer coordination. The isolated campaign preview supports waiting, reading and replying; room-only preview has no world clock. See living-world.md. Existing drafts and older content bundles are preserved.

## 0.9 narrative

The campaign tab exposes optional narrative JSON with biographies, historical fragments, finale challenge and epilogue choices. Preview a campaign to test narrative progression. Existing bundles and drafts without narrative remain valid. See narrative.md.

## Mystery Adventure

The campaign tab now offers a structured Mystery JSON editor and an isolated mystery preview. Contents include room links, coordinates, object interactions, evidence, actor tasks and topic effects. The fixed optical path mechanic and quest contract are implemented in MysteryEngine. This is not a visual general-purpose adventure scripting editor.
