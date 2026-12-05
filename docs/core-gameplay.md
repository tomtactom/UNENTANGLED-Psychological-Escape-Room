# Core Gameplay 0.7

## Loop

Explore the room → read four clues → freely compare pairs → solve an authored investigation → use newly available evidence-specific dialogue or keep the current decision → collect an archive trace. A conversation may end at any time. All first endings and relationships stay canonical. The player can enter post-ending exploration via "Fundstücke weiter erkunden"; inspection, comparisons and puzzles are then allowed but social actions are not. No requirement to replay a conversation.

The archive is a separate completion goal, not a gate on autonomy. It opens after all rooms with investigations have a first ending and the corresponding reward clue has been discovered. Its task is to group room traces by documented agreements, actual contributions, and perspectives. The original conversation completion count remains independent. No moral score. Wrong attempts give factual feedback and may be retried without penalty.

## Six room-specific mechanics

Office: choose the two documents that jointly establish assignment and completion status. Family: distinguish a habit, an invitation, a personal plan and a memory. Café: arrange the dated events. Apartment: assign statements to documented wording, Sam's interpretation or own plan. University: match documented contributions. Party: choose the two evidenced observations, leaving unverified intentions open. Each room has all six pairwise comparisons of its original four clues and an evidence-dependent dialogue path. Existing 31 endings remain.

## Content contract

A puzzle can have an optional challenge object: type (pair, sequence, classify, perspective, match, hypothesis), prompt, hint, feedback, items (ID → label), options (ID → label for assignments), answer (list for selection/order, map for assignments). All answer keys are private. The requires field lists discoverable clue IDs and reward is the unlocked clue. The investigation object contains objective, puzzle ID and archive category (agreement, exchange, perspective). The comparisons map uses sorted clueA:clueB IDs as keys. Arbitrary discovered distinct pairs are allowed; un-authored pairs yield a neutral observation. Variant choiceLabels can override labels for existing choices without changing their legal edges. New fields are optional for custom bundles.

The solve action sends id = JSON string {"puzzle":"id","answer":[...]} or an assignment map. PHP checks prerequisites, structure and answer; a failed factual attempt updates the notice only. The combine action is reserved for old puzzles without challenge. The compare action sends two discovered clue IDs separated by colon. The explore action toggles post-ending exploration. The solve_archive action uses puzzle ID archive and a room-to-category map, only in the lobby after unlock. Revision and CSRF protections remain in force. The archive DTO never includes the answer map. An authenticated Studio author can edit challenge JSON, comparison text and investigation metadata; the shared UI supports playtests.

## Compatibility

Existing IDs, clues and endings are preserved. Previously acquired reward clues retain their archive eligibility (no forced replay). Existing drafts without challenge fields retain the legacy mechanic. No new database or backend services. The PHP utility repetition score component now uses repeatPenalty for the penalty, avoiding overwriting the configured repetition feature weight.

## Verification

Run php tests/gameplay.php for six types, all 36 pairs, correct/incorrect answers, no combine bypass, private solution data, post-ending exploration, archive unlocking and reset, old bundles and utility regression. Browser tests exercise each puzzle and the archive at desktop and mobile sizes. This release adds mechanical variety and an initial archive objective; deeper narrative continuity, multi-character world simulation, and human playtesting remain future work.

Comparisons are saved in the current room snapshot (up to 60 unique pairs) and projected into the notebook; reversed pairs are deduplicated. Evidence-specific actions remain accessible from other non-terminal dialog nodes. Old saves lacking connections begin with an empty comparison notebook.
