# Dynamic Behaviour 0.6

## Design

The 0.3 MDHR-inspired psychological model remains the state processor. UtilityEngine introduces a competing-action policy instead of ordered first-match rules for nodes with utility content. Authored dialog graphs remain the narrative frame; authored variants and optional offers provide observable autonomous behavior. This is a deterministic, event-driven game simulation, not generative AI, a clinical model or a model of real player traits.

### Decision cycle

1. A player response contributes authored motive signals and event tags. MotiveEngine, SchemaEngine and RelationshipEngine update the fictional NPC state.
2. BehaviourMemory estimates the previous strategy's outcome from the NPC's own motive gain/threat and authored tension signal; a bounded moving average records this experience.
3. UtilityEngine constructs features: tension, frustration, compensation pressure, credit, trust, exchange, schema activation, individual norm/rule activation, motive activation/satisfaction/need, turn and pause context. Need is importance × activation × (1 − satisfaction), scaled to 0–100.
4. Candidate guards restrict actions to contextually appropriate situations. Each eligible candidate receives a base score plus sum(weight × feature/100), 0.05 × learned outcome, a recent repetition penalty up to 4, and deterministic seeded variation up to noise.
5. The highest score wins. Ties use lexical strategy ID, independent of JSON order. The selected candidate can adjust the NPC's own tension/frustration and supply its authored line, pose and optional offer. Other strategies remain unexecuted.
6. State, selected decision and a bounded decision trace are persisted. Reloading does not reroll the choice. Only observable behavior is sent to normal players.

### Autonomous steps

A voluntary Moment innehalten action advances one simulation step without taking a player decision. Motive/schema activation and tension can decay, while the relationship ledger remains unchanged. Up to two pause steps are available per dialog turn. Reflection or direct restatement competes under current state. Sustained repetitive interaction can also enable a repair initiative. A selected initiative may expose an additional response (npc_offer) to the player. The server validates whether that offer is currently available. All original endings remain available, including the global exit. No real-time timers, automatic consent, forced endings or background jobs.

## Content contract

Optional node.utility = {allowPause: boolean, noise: integer 0–10, candidates: map}. Each candidate ID is a profile strategy; base is an integer -100…100; weights map known features to integer -40…40; when maps features to inclusive min/max; effects may adjust only tension and frustration by -20…20. The default strategy is an unconditional candidate; alternate candidates require authored node.variants[id].line. Terminal nodes use the existing authored ending logic. Optional offer = {label, next, signal} follows the standard choice signal contract, points to an existing node, and has no separate clue prerequisite. npc_offer is reserved. At most 24 candidates per node.

Known feature keys: tension, frustration, pressure, credit, trust, reciprocity, schemaPeak, turn, paused, pauseCount, repetition, motive.<id>.activation/satisfaction/need, schema.<id>, norm.<id>, rule.<id>. All except signed reciprocity are in 0–100; paused is 0 or 100. Turn and pauseCount features are capped at 100. Repetition measures repeated strategies among the last six reactions (25 points per repetition, capped at 100). Candidate effects apply once, after selection. Internal trace includes eligibility, score components and effects; last 20 decision summaries and last 50 psychological events are retained.

Built-in content: 25 active nodes across 6 rooms, existing 31 endings. The new authored alternatives are reflect, restate and repair, with individualized text for every node. The same candidate policy can be edited in Level Studio. Existing content without utility (including saved Studio drafts) continues to use the 0.5 authored conditions; export the old draft before replacing it with current content. Optional seed, learning and trace fields are backward compatible with existing room schemaVersion 2 and campaign version 1. Old room states acquire new fields on their next social transition or pause; no retrospective learning is inferred.

## Reproducibility and relationships

A new campaign receives a random seed; each room derives its seed from campaign seed and room ID. Direct room preview can use an explicit seed. Same content, initial state, seed and action sequence give the same decisions. Replays can have different starting relationships but cannot commit new canonical learning; a first completed room merges changes in bounded strategy estimates into the directed relationship ledger. Learning means the NPC's simulated previous payoff, not reinforcement of player compliance.

## Testing

php tests/dynamic.php: deterministic replay, competing scores with identical eligibility, state-dependent winners, illegal offers, pause limits, private values, old saves/bundles, bounded histories, all live nodes, cross-room memory, invalid utility definitions. Existing psychology/campaign tests and all 31 endings remain in CI. HTTP and browser tests include autonomous actions, inspector and seeded preview.

All formulas, authored signals and numerical bounds are game design choices, not empirically calibrated measurements. Human playtesting is separate. This version does not implement unconstrained natural-language generation, automatic live publishing, multi-agent conversations, or real-time background NPCs.
