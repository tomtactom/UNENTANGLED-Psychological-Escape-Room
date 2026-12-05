# Playtesting protocol 0.9

## Purpose

This is an exploratory evaluation of the game, not a validated psychological test or a clinical intervention. The six optional custom questions concern fun, curiosity, clarity, perceived agency, immersion and challenge (1–5, each optional). The active browser log estimates foreground time and aggregates counts of visits, inspections, comparisons, puzzle attempts/solutions, dialogue actions, pauses, exits, resets, errors and world actions per room. It records the last visited room and current progress. No actual player names, user IDs, cookie IDs, raw answers, dialogue choice IDs, psychological scores or timestamps are exported. No automatic transfer or server collection; the player controls export and deletion. Foreground time includes inactive time while visible and is approximate; concurrent tabs can overwrite each other's local aggregate, so use one tab. A campaign reset deliberately does not clear a running evaluation. End and erase before starting a new independent test. Local data persists until erased or browser storage is cleared. JSON is the full export; CSV contains room-level metrics.

## Human evaluation plan (not yet performed)

Recruit 6–10 consenting adult players unfamiliar with the game, including mobile and desktop users and different levels of adventure experience. Explain the fictional content and the voluntary data export. Do not collect clinical data. Ask them to play normally, stop whenever they prefer and avoid explaining puzzle solutions. Record device category separately only with permission. Invite a brief retrospective interview: What made you curious? When did you stop exploring? Which puzzle felt satisfying or confusing? What surprised you? Did choices feel meaningful? What did the finale mean to you? Ask for the optional export only after explaining handling and deletion. A participant can decline any part. Report sample size and missing responses; distinguish observed behavior from self-reports.

## Evaluation criteria

Primary exploratory signals: distribution of fun/curiosity/immersion ratings, proportion discovering at least one fragment, archive and finale completion, points of disengagement, repeated puzzle attempts and qualitative reasons. A low puzzle attempt count can mean clarity or skipped content; a high count can mean challenge or confusion. Foreground time and last visited room are not proof of enjoyment or dropout; check with the participant. Do not rank personal social choices. Use medians and ranges with raw counts for small samples. Suggested design targets (not results): median fun >=4/5, median clarity >=4/5, at least half the sample discovering the finale, no repeated blocker affecting multiple players. Reconsider the targets after the first real playtest.

## Automated simulated routes

php tests/narrative.php exercises three explicit policies: finish encounters without clues, return to investigate after endings, and investigate before leaving. This checks reachability, continuity and alternative exits. It is not a simulation of human feelings or evidence of game enjoyment. tests/playtest.mjs checks opt-in, local aggregation, foreground timing, deletion and exports; browser tests exercise the finale and export controls. Actual human playtests and empirical evaluation remain open.
