# Changelog

## Unreleased

## v0.14.2 - 2026-12-14

### Fixed

- Recommend `final` for Actions and Query Objects instead of requiring it, allowing framework requirements, justified inheritance and project testing conventions. Keep `final readonly` as the Service default without removing `readonly` for mocking, and prefer real objects, framework fakes, container substitution or existing interfaces over new interfaces that only bypass `final`.
- Start the STDIO MCP integration test through the standalone host and move interrupted measurement cleanup into a separate method, preserving the original error and failed-write handling.
- Run the real SDK checks against Laravel AI 0.11.3 and MCP 1.2.1 and 1.4.0, including Boost on the AI 0.11 profile. Keep the historical compatibility fixtures. Package constraints and dependencies are unchanged.

## v0.14.1 - 2026-10-27

### Fixed

- Isolate background map coordinators and workers from the CLI/MCP client's process group so terminal group cleanup does not cancel builds or lose ready maps. Report missing POSIX session support explicitly without changing memory budgets or idle retention.

## v0.14.0 - 2026-10-27

### Added

- Add explicit `graph_runtime.representation=rust` for standalone Basic maps, independently of the PHP or Mago parser. Keep PHP as the default until large-project parity is verified.
- Store, compose, patch, restore and query Basic graph data in runtime 0.2.0 with bounded PHP responses, generation leases and explicit memory admission. Retain PHP audit rules and proposed-change assessments over temporary bounded projections.
- Verify native composition, queries, dependent updates and restore through CLI and MCP with both parsers on macOS and Linux, ARM64 and x64. Ship the sort implementation's license notice in the runtime binary.

### Fixed

- Preserve the active native owner's memory registry entry when retiring an older generation in the same process.
- Apply audit product exclusions before native-backed context rules and legacy assessments, independently of graph exclusions.
- Resolve context selectors before looking up tests, retaining full temporary test witnesses for paths and FQCNs.
- Remove native snapshots and pointers during explicit epoch-protected cache clear while allowing pinned RAM queries to finish.

- Drain active responses before updating a reused native worker or checking its readiness, preventing large socket responses from producing false runtime-disconnection failures.
- Compare native cache scope metadata by field values rather than JSON key order, preserving valid restore and patch reuse.

Runtime 0.2.0 is installed separately beside watcher-only 0.1.0. It is not downloaded by normal map queries, and an unavailable Rust map does not fall back to PHP. Four-platform execution is verified. Large-application parity and public latency acceptance remain open; these changes do not enable global hooks or automatic audits.

## v0.13.0 - 2026-10-27

### Added

- Integrate the versioned daily graph runtime with native observation, selective catalog updates, matching search deltas and explicit last-confirmed metadata.
- Preserve complete runtime-v2 confirmation on worker error responses and validate it for known jobs.
- Expose admission counters and separate pre/post GC memory observations without changing memory limits or reservation multipliers; report unknown RSS and allocator fallback explicitly.
- Add explicit `runtime global-limits status|set` administration for shared tool-home memory ceilings, with live admission and lease-safe LRU retirement.
- Retain active maps for 900 seconds of user/code inactivity with a shared tool-home queue and LRU registry. Restore graph, dependencies and search from one atomically published segmented manifest.
- Expose search execution mode separately from cache outcomes, preserve snapshot pagination, and guard pinned source reads against changed bytes.

### Fixed

- Refresh map controllers after Composer metadata changes, enforce global admission before cache hydration, reuse unchanged product segments and guard large cache records before serialization. Run native process regressions for dependent PHP changes on all supported platforms.

### Changed

- Use `graph-runtime-v2` and `runtime_semantics=2`. Legacy whole-map freshness booleans are nullable for last-confirmed or unverified observations. Completeness remains independent.
- Pin implementation identity once at standalone process startup and require restart for old loaded MCP code after an upgrade. Locate endpoints without starting the parser or hashing the repository on every query.

Performance acceptance remains open pending the complete CLI/MCP measurements and independent QA. Cold and major-change 20 second targets are separate open requirements.

## v0.12.0 - 2026-10-26

### Added

- Add Git-family MCP binding for individual worktrees and task folders, with one-source configuration inheritance, explicit named profiles, separate root state and visible configuration provenance.
- Refresh settings at request boundaries without changing the bound root, resetting task beginnings or granting inherited operational permissions. Reject stale results and conflicting root changes.
- Export family MCP configuration without installing hooks or activating client settings; retain fixed `--project` integration.
- Add real Git, STDIO, SDK compatibility and client acceptance support with metadata-only logs.

### Fixed

- Fail closed when Git cannot identify the main checkout or a selected configuration directory cannot be searched. Do not treat inaccessible worktree settings as missing or fall back to another source.
- Preserve explicitly granted execution, write and runtime-route options in background graph coordinators and workers without granting permissions from inherited settings or removing drift checks.
- Report unsafe omitted audit sources explicitly instead of listing them as audited.

## v0.11.1 - 2026-10-26

### Fixed

- Start standalone background coordinators and workers through the known Composer binary proxy so installed packages load the tool's dependencies correctly, including custom binary directories and symlinked proxies. Preserve explicit test entrypoints and the checkout fallback without loading the analyzed project's autoloader. Add an isolated Composer installation smoke test covering ready/current map preparation and nonempty CLI/MCP search to the existing runtime-install CI job. Native engine 0.2.0 is unchanged.

## v0.11.0 - 2026-10-26

### Added

- Add standalone `map prepare`, `map status JOB_ID` and `map result JOB_ID`, with the equivalent `architecture-map` MCP tool. Share background jobs and ready Basic generations between CLI and MCP clients for the same repository, profile and analysis identity.
- Add native `basic-file-facts-v1` extraction in Mago engine 0.2.0, with bounded batches and validated source, configuration, mapping and engine identities. Basic graph consumers retain file-local facts without transporting the full neutral syntax tree.
- Persist validated graph contributions and prepared catalog state outside standalone repositories. Separate readiness, freshness, analysis completeness and cache persistence in lifecycle metadata.

### Changed

- Keep ready catalog queries in their resident worker, with source and identity checks before and after the read. Retire replaced generations after in-flight queries drain, expire idle processes, and invalidate RAM and disk generations on cache clearing.
- Preserve detached builds after client disconnects and record exceeded request budgets without treating a still-building job as a successful result. Keep task beginnings and explicit Basic/Deep permissions separate from map jobs.
- Require the matching engine 0.2.0 binary after upgrading the package. Missing, incompatible or failed Mago installations remain explicit errors; PHP requires an explicit engine selection.

### Fixed

- Drain partial Mago output before sleeping, enforce the shared stdout/stderr response budget, and close failed sessions without a second callback exception or implicit retry.
- Avoid reusing retired job identities when source content changes and later returns to its earlier value. Preserve source checks for same-size, same-timestamp edits and stale paginated results.
- Preserve incomplete graph-query analysis and response-local traversal diagnostics in resident workers without changing the generation's diagnostic metadata.
- Recover admission capacity from the oldest terminal job records within the existing 64-record history, protecting active generations, queued builds and in-flight queries. Expired IDs remain explicitly unavailable.
- Record request-budget overruns after queries on catalog fallback and full-product paths as well as ready catalog reads, preserving the returned facts, freshness and original request clock.

### Limitations

- This release does not guarantee 20-second cold builds, 2-second restores, 3-second incremental updates or 100 ms ready queries. Performance acceptance remains open. Binary distribution targets are macOS and Linux on ARM64 and x64; publication of matching artifacts and activation of an installed integration are separate steps.

## v0.10.0 - 2026-10-25

- Preserve incomplete graph-query status after traversal limits. Include Modules and Composer source roots in symbol context, while keeping configured file-audit paths separate and vendor unread.

- Keep standalone Basic graphs fresh when external settings materialization differs from repository formatting, while detecting real source/settings changes. Quote newly generated Claude hook paths with spaces and require a concrete question for blocking information gaps or needed Deep consent.

- Default CLI, MCP and hooks to Basic source analysis and advisory reaction, including existing profiles. Keep findings, incomplete checks and stale task results truthful; explicit enforce controls blocking independently of strict warnings and full output.
- Keep Deep semantic analysis behind recorded repository/task consent, with separate runtime and custom-PHP permissions. Expose consent adapters in standalone CLI, Artisan and MCP without claiming human authentication.
- Include project Modules, current call/interface incompatibilities, source relationships and candidate tests in Basic. Preserve first task beginnings through retries and resume, invalidate stale PASS, and keep skip unverified.
- Report Basic scope and relevant source gaps; update agent instructions to investigate source, ask about missing decisions and hand off remaining failures. Preserve developer-owned hook files on reinstall.

## v0.9.3 - 2026-10-15

- Let partial analysis warn by default in task control, MCP, hooks and guards. Add `audit.incomplete_analysis=block` to require completeness. Keep partial status, notices and analysis-only findings visible, including in strict guards; retain blocking architecture errors, ordinary strict warnings, audit failures and task freshness checks. Never recreate existing task beginnings.

## v0.9.2 - 2026-10-15

- Recognize native PHP reflection metadata for classes, properties, attributes and type descriptions in endpoint analysis on PHP and Mago. Preserve element types through array access, foreach and source helpers, and refine abstract reflection types with instanceof. Keep reflected execution, evaluated values, attribute argument evaluation and autoloading filters explicitly unresolved; preserve project overrides and argument effects.

## v0.9.1 - 2026-10-15

- Read standalone runtime routes after source analysis so large snapshots cannot block on undrained process pipes or expire while source files are being analyzed. Preserve runtime opt-in, the 30 second registration timeout, bounded output and process cleanup.

## v0.9.0 - 2026-10-15

- Bound runtime-route stdout and stderr reads before buffering to prevent continuous application output from exhausting memory on Linux. Preserve explicit runtime opt-in, incomplete results, timeout and process cleanup.

- Add interchangeable Mago/Rust and PHP analysis engines backed by a neutral syntax model across audits, catalogs, graph and impact queries, revisions, public API and AI task control. Default to Mago for existing and new configurations; require an explicit PHP choice instead of automatic fallback.
- Derive analysis PHP versions from project settings and Composer, report engine and configuration origin through CLI and MCP, retain immutable task beginnings across engine changes, and include engine/source identities in analysis caches.
- Block verification on syntax errors without baseline or inline suppression, retain analysis of other files, and distinguish unsupported valid syntax from project syntax errors. Preserve legacy PhpParser custom rules under explicit PHP and check portable-rule declarations before construction under Mago.
- Support architecture guidance, scaffolding, audits and task control in plain PHP and Laravel Composer packages using their own source roots, namespaces and placements. Require explicit selection for ambiguous generation locations.
- Apply package classification and configured source roots to port boundaries and companion implementations, enum casts, integration imports, service locators and observer registration checks. Resolve model namespaces and aliased ObservedBy attributes without loading the inspected package.
- Share neutral syntax vocabulary strings and traversal order across engines to reduce retained Mago syntax memory. Give service-dependency warnings the actual service call witness instead of an unrelated first observation.
- Add a versioned engine installer with integrity checks and native build workflows for macOS/Linux ARM64/x64, including static Linux executables. Binary publication and user installation remain separate release operations.

- Preserve the parent PHP memory limit in both standalone runtime-route drivers, disable coverage collection in the route child, and overlap fresh registration with independent source checks before awaiting the full endpoint context.

- Write full audit/guard JSON without terminal formatting or whole-report newline copies, preserve full MCP text/structured responses through incremental JSON serialization, and transfer worker facts in bounded chunks. Release full MCP responses and allocator pages between requests, and restored graph contributions before full-audit replacements, to avoid memory-dependent serial fallback.

- Reuse parser grammars without retaining source tokens or error stacks, share bounded analysis facts and declaration indexes, reuse successful root method lookups within each source index, and parallelize large full standalone audits with tool-only workers and serial fallback. Preserve distinct route witnesses through compact worker transport and index handler registrations once per route map.
- Persist bounded hashed analysis facts outside repositories, invalidate them using content and configuration/tool identities, and keep corrupt or unwritable caches as misses. Reject modified tool sources in running standalone processes.
- Reuse verified audit freshness in task checks and keep long audits outside task-state locks. Preserve reserved beginnings, explicit skips and conservative decisions when concurrent checks replace task state.

- Preserve the invoked executable in exported MCP and hook commands so Composer-installed tools retain their autoloader.
- Feed source-only standalone controller checks from bounded HTTP source discovery, including declared project directories. Retain known routes and explicit unresolved/limit notices without executing application PHP.
- Add explicit `--runtime-routes` for fresh application route snapshots in an isolated PHP process or existing Docker Compose container, including exported MCP and hooks. Keep default source-only analysis and custom-rule execution permissions separate.
- Release graph construction inputs before endpoint analysis and retain final suppression source text only for annotated files, without raising analysis or PHP memory limits.

- Index enum names and mirror-implementation file counts once per audit rule instance, avoiding repeated application-directory scans while preserving ambiguous matches and fresh subsequent audits.
- Keep unavailable route handlers as explicit analysis notices with their route witnesses, preventing a missing or external controller from silently passing task verification.
- Match fully qualified runtime route handlers consistently; reuse bounded endpoint source syntax and handler analysis without merging route witnesses or middleware contexts.
- Recognize observed class aliases and standard request, abort, authentication and redirect operations; preserve project overrides, session writes and unresolved dependency calls.

All notable changes to `gracjankubicki/laravel-architecture-kit` will be documented in this file.

## v0.8.0 - 2026-10-14

### Added

- Add an isolated standalone CLI and MCP host for externally configured repositories, with source-only defaults, external caches/reports and explicit execution/write opt-ins. Document global installation through composer-bin-plugin.
- Export user-level Codex and Claude Code hooks without changing client settings. Preserve immutable task beginnings through retries/resume, compare new errors separately from existing findings, and keep missing/incomplete/drift/skipped results unverified. Report exported and historically observed integration states without claiming activation.

## v0.7.1 - 2026-10-12

### Fixed

- Classify endpoint analysis notices by explicit reason codes instead of symbol text. Recognize bounded Carbon factories and conversions, native enum factories and case arrays, JSON/hash/regex calls and separately analyzed PHP callbacks; inspect project function and method overrides first.

- Store catalog receiver chains as per-file links instead of repeatedly nested JSON. Preserve legacy descriptor resolution and cache round trips, and stop with explicit partial-analysis diagnostics before receiver allocation exceeds safe budgets.

- Preserve endpoint model writes through fill/forceFill and whereKey chains, and follow statically resolved custom Eloquent builders while keeping model identity, project overrides and unresolved factories explicit.
- Preserve earlier endpoint write and effect witnesses when later observations exceed the bounded report; replace unknown observations without overwriting concrete effects.

## v0.7.0 - 2026-10-07

This release adds source maps and change preflight for Laravel applications: find an entry point, follow its relationships, inspect the effects of a proposed change, and compare architecture across revisions. CLI and MCP reports retain source evidence and explicit uncertainty. Static relationships do not prove runtime execution or passing tests.

### Fixed

- Resolve missing-test relationships for bounded dynamic HTTP IDs and literal Artisan class-command dispatch. Read required factories as bounded auxiliary sources without expanding the audit scope; retain incomplete diagnostics, strict policy and fresh analysis with cached test facts.

- Make the target freshness regression deterministic by mutating its source after actual reads in an isolated test process, while preserving stale-report and reference rejection assertions.

- Restore CI compatibility with Testbench 11 query helpers, explicit Pest harness configuration, current generated Boost guidance and nullable Reverb array items. Preserve the test matrix and analysis checks. Give the coverage process 1 GB for instrumentation while ordinary tests retain 512 MB and graph safety limits stay unchanged.

### Added

- Add source-only `architecture-search` and `architecture-graph` MCP discovery, bounded relationship/path/impact pages, separate graph scope, per-file catalog cache, and source evidence with explicit incompleteness. Add parser-call measurements and preserve source-bounded diagnostics in warm cache results.

- Show incoming and outgoing execution impact, add immutable proposal continuation through CLI/MCP, and list explicit method choices for class/file signature overviews. Preserve source-only analysis, conditional event suppression and proposal freshness.

- Trace source authorization through Gate, policies, hooks, user/controller checks, route middleware and Form Requests in impact/path. Summarize shared rule sites, preserve conditional and exception witnesses, paginate through reach, and use source-only CLI/MCP settings.

- Declare target architecture through safe static JSON and inspect migration through shared CLI/MCP reports, future-file guidance and an opt-in guard. Preserve current audit and suppression witnesses, require human-accepted references for new-only enforcement, and prevent scope/configuration changes or incomplete analysis from claiming code improvement.

- Compare architecture across Git and working revisions through opt-in CLI/MCP, with source-only per-state or explicit shared configuration, separate structural/Laravel/DATA witnesses, move evidence, candidate mappings, scope changes and partial/freshness limits.

- Add opt-in package public API comparison across Git/working sources, including production Composer PHP, Laravel and declared MCP contracts, internal exposures, partial evidence and explicit version policy.

- Declare directory, namespace and glob roles, application kinds and named modules. Share classification, provenance and module relationships across audit, context, search, impact, reach and file rules; support optional unknown-layer reporting and contextual organization proposals. Keep default findings and shared models unchanged.

- Add source-only reach reports through CLI/MCP with unique direct/indirect counts, distinct code/entry/DATA units, informational layer witnesses, immutable continuation pages and explicit analysis/freshness limits. Preserve legacy impact calls.

- Add literal declaration search through CLI and MCP, with kind filters, stable candidates, explicit impact/path selectors, static configuration, source boundaries and freshness.

- Table searches in `impact` CLI/MCP with exact or literal substring matching, connection/effect filters, source operations and bounded caller/HTTP/console/async paths. Shared DATA semantics, global uncertainty and freshness remain explicit.

- Add source-only DATA effects to CLI/MCP impact reports: separate subject and consumer paths, Eloquent relations/pivots/scopes/builders, Query Builder joins/subqueries, literal SQL and named or anonymous migrations. Preserve connection identity, preparation boundaries, partial effects, limits and source freshness without connecting processes through shared tables.

- Add source-only A-to-B path queries for class, method and file endpoints through CLI and MCP. Separate dependency and execution paths, preserve Laravel conditions, stop at unread external boundaries, and explain exact layer violation witnesses.

- Trace registered Artisan commands and scheduled command, job and callback tasks in impact reports, with aliases, inherited handlers, registration sources, schedule options, filter short-circuit and separate task/worker success conditions. Preserve source-only CLI/MCP analysis and explicit uncertainty.

- Add source-only execution flows through job dispatch, chains, batches, event listeners and Eloquent lifecycle events, with contextual event suppression, separate execution mode and timing, independent freshness and bounded CLI/MCP reports.

- Discover HTTP route declarations automatically in impact reports, with precise controller/callback invocation chains, group and resource metadata, independent source freshness and explicit static-analysis limits. Share the report through CLI and MCP without executing application code.

- Add static move preflight for file relocation and class or namespace renaming through CLI and MCP, with Composer autoload mapping and freshness, collisions and explicit registration limits.

- Add static impact assessment for deleting a method, class or PHP file, including surviving fallbacks and required implementations, through CLI and MCP.

- Add opt-in method signature inspection and static proposal comparison to CLI and MCP impact, with separate breaking, check and compatible evidence for immediate callers and declaration contracts. Preserve existing impact responses and audit graphs.
- Add `architecture-kit:impact` and the read-only MCP `impact` tool for bounded class, file, and method relationships before a change. Reports separate resolved calls, possible contract targets, callable references, class context, test candidates, and incomplete analysis.
- Cache optional per-file impact facts under a separate fingerprint without changing audit dependency edges or existing tool contracts. Generated guidance directs agents to inspect impact before editing.

## v0.6.2 - 2026-10-03

### Added

- Read closure-based container registrations for `bind`, `singleton`, and `scoped`, including inferred return-type contracts and statically visible implementation alternatives. Factories are never executed; dynamic or ambiguous Fortify response bindings remain explicit incomplete analysis when used.

### Fixed

- Avoid missing-argument crashes while reading container registrations.
- Keep namespace-cycle locations identical in full and changed audits, so existing baseline and inline suppressions apply in both modes without changing the baseline format.

## v0.6.1 - 2026-09-23

### Added

- Support `laravel/mcp` 1.x while retaining support for 0.8 and 0.9.

### Fixed

- Adapt MCP protocol and stdio tests to the APIs exposed by Laravel MCP 0.x and 1.x.
- Recognize `Laravel\Mcp\Server\Middleware\AddWwwAuthenticateHeader` on real MCP routes without hiding unresolved vendor middleware.

## v0.6.0 - 2026-09-22

### Added

- Separate non-blocking `suggestions` and `analysis` channels from enforced audit findings in CLI, `--agent`, `--json`, and MCP output. Suggestions include placement, reason, trace, and route identity; analysis notices identify unresolved code and limits without changing error or warning counts.
- Preserve distinct route contexts and case-insensitive method identity, and improve framework semantics for collections, query callbacks, user guards, dates, API Resources, and connection serialization.

### Changed

- A write reached through GET or HEAD is no longer an error or warning by itself. Existing enabled rules still enforce their boundaries, while incomplete endpoint analysis remains visible and non-blocking in `--strict`.

## v0.5.0 - 2026-09-19

### Added

- Add an optional Fortify 1 architecture profile with first-install detection, explicit selection, fail-closed compatibility diagnostics, generated guidance, MCP output, and contract-aware audit checks. Native `create()`, `reset()`, `update()`, and `toResponse()` extension points remain valid without disabling whole-folder rules; confirmed registration mismatches are errors and dynamic targets remain explicit strict-blocking warnings. Architecture Kit does not install Fortify or change authentication configuration and the profile remains independent from Inertia.
- Add an optional Inertia 3 architecture profile with first-install detection, explicit selection, compatibility diagnostics, generated guidance, MCP output, and two audit checks. Actions and Query Objects cannot depend on Inertia, and page props cannot receive an unfiltered request. Architecture Kit does not install or update Inertia, and the existing endpoint and missing-test analysis keeps its Inertia semantics when the profile is disabled.
- Add the verified `laravel-ai@0.11` profile and the atomic `0.10 -> 0.11` upgrade guide. Install, sync, doctor, planning, MCP, and the real-package CI matrix now cover Laravel AI 0.8 through 0.11, including prompt, stream, structured-output, and version-specific queued fake behavior without contacting a provider.

### Fixed

- Recognize supported Laravel, Inertia 3, and Fortify 1 calls in endpoint and test-reachability analysis. The v0.5.0 implementation reported explicit session writes on GET or HEAD routes and dynamic framework dispatch through strict-blocking warnings. The v0.6.0 policy preserves the effects but moves placement advice and unresolved analysis into `suggestions` and `analysis.notices`.
- Recognize factories used by models extending Laravel’s standard Auth User, including aliases and local intermediate classes.
- Recognize direct Laravel AI agent and file operations through SDK contracts, aliases, typed receivers, assignments, and bounded fluent chains instead of class-name suffixes. Unrelated `prompt()` methods and project-owned `Tool` interfaces stay clean, while unresolved calls on confirmed SDK symbols report `W_LARAVEL_AI_ANALYSIS_INCOMPLETE` and block strict mode.

## v0.4.1 - 2026-09-16

- Resolve Laravel HTTP and factory test relationships for missing-test without crediting unrelated methods. Report incomplete analysis as a warning that blocks strict guard, and clarify that static relationships do not prove execution or assertion quality.

### Fixed

- Clarify that Saloon owns application-written direct HTTP while appropriate official SDKs keep HTTP or gRPC inside provider adapters. Generated guidance now separates Action tests from adapter tests and requires an SDK isolation seam for transport, credentials, authentication, and token refresh. The audit allows integration DTO mapping inside infrastructure adapters, rejects those DTOs in Port signatures, and reports HTTP adapters that bypass an available Port without granting a general `Client` exception.
- Make Thin Controller Service dependency findings route-aware. Read endpoints may use the enabled read boundary, writes retain the Action advisory, and imports/unused injection no longer produce duplicate findings. Constructor dependencies are attributed to endpoint usage.
- Detect supported database writes and side effects through bounded reachable method analysis on GET/HEAD endpoints, with call-chain evidence. Unresolved routes/calls and exhausted limits report a distinct warning rather than claiming a safe read. Fresh route discovery ignores stale route cache only in its child process; changed dependencies recheck affected controllers.
- Align generated read-flow guidance with the Services fallback and document static-analysis limits. Existing direct controller validation/write/transaction/dispatch checks and output schemas are preserved.

## v0.4.0 - 2026-09-12

This release is about the moment before an agent writes code and the moment after it does. It answers which rules govern a file that does not exist yet, scaffolds that file so it passes the audit, reports what a change to a symbol would break and which tests cover it, and explains a finding against the symbol at fault rather than restating the rule. The audit can now read outside `app/`, where an agent could previously hide logic and leave the gate green. The project graph is kept between runs, which takes `guard --changed` from 6.44s to 0.47s on a large application.

A project that changes no configuration gets exactly the audit it had before: the new scope and the `missing-test` rule are both opt-in. The graph cache is on by default because it changes how long an answer takes, not what it says. See [UPGRADE.md](UPGRADE.md) before updating.

### Added

- Added `architecture-kit:file-rules` and the read-only `file-rules` MCP tool, which return only the rules that govern one path instead of the full guideline. The path does not have to exist yet, which is the point: the question is asked before the file is written. Each architecture is reported as `enforced` or `advisory`, so a green guard is no longer mistaken for full compliance, and as `governs` or `shared`, so it is clear which guideline actually describes the file. Custom project rules are reported in a separate `project` list, and project-wide rules such as `layer-dependency` and `namespace-cycle` are reported as always active.
- Added `architecture-kit:make` and the read-only `scaffold` MCP tool, which emit the files, folder, namespace, naming, and base classes a new element of an enabled architecture needs. The interactive command writes the files and refuses to overwrite an existing one; `--agent` and the MCP tool write nothing and leave that decision to the agent. Skeletons are built to pass this package's own audit, and a test verifies that for every supported architecture. A name is rejected before anything is planned when it is not a plain PHP identifier, when it would escape the architecture folder, when it is a reserved PHP word, or when its suffix marks a different kind of class. The rejected suffixes are read from the audit rules themselves, so the generator cannot drift from what the audit accepts.
- Added a configurable audit scope. `audit.paths` in `config/architectures.php` lets a project have the audit read directories outside `app/`. Until now every file outside `app/` was invisible, so business logic closed inside a route file left the gate green for no reason other than where the file was saved. The new `route-logic` rule reports inline validation, a direct model write, a transaction, and a dispatch inside a route definition, using the signals the package already applies to controllers rather than a second definition of the same idea.
- Added the `missing-test` rule, which reports an architecture element that no test depends on. It is controlled by `audit.missing_test` in `config/architectures.php`, one of `off`, `warn`, or `error`, and defaults to `off`, so a project that does not change its configuration gets exactly the audit it had before upgrading. The rule reads the dependency graph instead of a naming or folder convention, so it covers every architecture wherever its elements live, and a test that reaches an element through another class still counts. Interfaces and traits are exempt, and an enum is reported only when it declares methods. Enabling the rule also brings `tests/` into the audited scope and keeps test files in the graph even when an exclusion pattern matches them, because without them the rule would report every class as untested. Rules written for application code never fire inside test files.
- Added the tests covering a symbol to `architecture-kit:context` and the `architecture-context` MCP tool, including coverage reached through another class, with a ready `run_tests:` hint in `next`. An agent can run a narrow relevant set before the full suite instead of learning the effect from a red run. Coverage is resolved by filtering files on the class's short name and parsing only the matches, so the answer costs seconds rather than a full graph build.
- Added an optional occurrence to `architecture-kit:explain` and the `explain-finding` MCP tool through `--path` and `--line`. The explanation then names the symbol at fault, resolved from the project graph rather than from rule messages, and states the remedy against that element. Where the rule names a destination, the answer carries a `proposal` describing what to move and where; it is text to apply or reject, and the package still edits nothing. Calls without a path keep the previous output.
- Added a project graph cache, on by default, so a run parses only the files that moved. `guard --changed` used to pay a full graph build on every run even though its rules check a handful of files, because a changed edge can reveal a cycle through an untouched one. Measured on an application with 11566 files: `guard --changed` 6.44s to 0.47s and `context` 19.63s to 0.75s, with the answer unchanged. A full audit is unaffected, since its rules need the syntax tree of every file they check. An entry is discarded when the enabled architectures, custom rules or audited scope change, and when the package sources change, which is hashed rather than tracked by a constant. A file is parsed again when its modification time or size moves; the run follows the files the project has, so a deletion leaves the graph and a contribution missing from an entry is rebuilt rather than assumed present. File state is stat rather than a content hash, which costs 0.02s against 1.58s on every run. An entry that would not fit in the remaining memory budget is skipped rather than allocated, in both directions: restoring peaks at 5.7x the stored file and writing adds to that, and the write is sized from the graph itself so a first write under a new fingerprint is checked too. `audit.cache` in `config/architectures.php` turns it off or moves it, the default location is inside `storage/`, and `architecture-kit:cache-clear`, with `--path=` for a location the configuration no longer names, removes it. The stored file carries a hash of its own contents, because a damaged entry can still be well formed: one stripped of its symbols is indistinguishable from a file that declares none. A corrupt or oversized entry rebuilds instead of failing and is reported by `audit`, `guard` and `context`: `--agent` output carries a `cache` field, declared in the published schema, and human output prints a note.

### Changed

- Changed the project graph to record a stand-in symbol for a file that declares no class of its own, so its dependencies become visible. Classless Pest tests and route files previously contributed nothing to the graph. Application files under `app/` are unaffected, so layer and namespace-cycle findings are unchanged.
- Changed `architecture-kit:context` to read the audited project scope instead of always reading `app/`. A project that widened `audit.paths` was getting findings for a route file from the audit while the context reported nothing depending on the symbol used there.
- Changed relationship ordering in `architecture-kit:context` from alphabetical to an `impact` level derived from the recorded edge: `breaking` for inheritance and contracts, `signature` for types in a signature, `usage` for executable references, `context` for weak ones. `--limit` now cuts the least dangerous relationship first; previously a subclass that stops loading could fall out of the answer while a passing type reference stayed in it. Each relationship carries its level in the payload.
- Changed graph ordering to sort on precomputed keys instead of comparing arrays in a callback, which takes the edge sort on a large project from 0.61s to 0.09s. The order is unchanged: numbers are zero-padded so they still compare numerically, and a test asserts the result against the comparison it replaced. Edge deduplication moved to the file that produces the edges, where it always belonged, since the key includes the path and two files could never collide.

### Fixed

- Fixed project-relative path resolution so `.` and `..` segments are collapsed before a path is compared with the project directory. `app/../routes/api.php` is no longer treated as an application file by file-scoped guidance.
- Fixed `FolderPurityRule::supports()` reporting architecture-scoped folders regardless of configuration. It now mirrors the gating already applied in the rule's checks, so file-scoped guidance no longer promises a folder purity finding for `app/Services`, a Value Object folder, or `app/Models/Builders` while the matching architecture is disabled. Audit output is unchanged: the skipped check returned nothing in that configuration, and unparseable files are reported before rule support is consulted.

## v0.3.0 - 2026-09-11

This release contains no new features. It fixes correctness and reliability problems in the audit, the guard, and the generated agent hook. Three fixes can surface as new failures in a project that changed nothing on its side: a previously silent audit may start reporting findings, a stale inline suppression is now reported as a warning that fails `guard --strict`, and `audit --changed --update-baseline` is rejected. See [UPGRADE.md](UPGRADE.md) before updating.

### Fixed

- Fixed relative path normalization so audit, graph, doctor, and planner strip only the project directory prefix. A project whose base path ends with a segment that repeats inside file paths, such as `base_path()` equal to `/app`, no longer loses the `app/` prefix and no longer reports a silently green audit.
- Fixed audit memory growth by releasing each file's AST immediately after its rules run and its symbols and dependencies are accumulated into the project graph. The graph is now built in a single streaming pass, and the audit aborts with an explicit message when the remaining memory budget is insufficient instead of ending in a fatal error.
- Fixed the syntax-tree memory estimate that guards a single oversized file. It is now based on token count, which tracks node count closely, instead of source size alone, whose cost per byte varies by a factor of 448 between a long string literal and a dense array. A byte-based fast path still skips the extra work for files that fit under any measured density.
- Fixed `architecture-kit:audit` accepting `--changed` together with `--update-baseline`, which rewrote the baseline from a narrowed scope and silently dropped suppressions for files outside it. The combination is now rejected in both human and agent output.
- Fixed external process execution in audit and doctor by replacing `exec()` with `Symfony\Component\Process\Process`, so an unavailable binary or a runtime that blocks process execution degrades to the documented fallback instead of raising an unhandled error.
- Fixed unhandled audit exceptions on the guard path: `architecture-kit:guard` and the `guard` and `audit-changed` MCP tools now return a structured, readable failure instead of propagating the exception to the agent hook.
- Fixed the generated agent hook for applications located in a repository subdirectory. The `guard.sh` script resolves the project directory from its own location, and the Codex hook command prefers the current project directory before falling back to the repository root.
- Fixed inline suppression matching so a directive written in a multi-line docblock applies to the findings it covers, and so one comment can suppress several rules. A known suppression that matches no finding is now reported as an `invalid-suppression` warning instead of being silently ignored.
- Fixed the missing `Architecture` import in `ArchitectureResourceManifest`, so its `array<int, Architecture|string>` parameter contract resolves to the real enum instead of a class that does not exist in that namespace.
- Fixed dead code and imprecise contracts reported by static analysis: `SaloonRule` no longer takes a filesystem and base path it never used, two unused methods and several always-true guards are gone, optional project state is now expressed as an explicit null check, node-set searches no longer build a throwaway namespace node, and every array contract in the package declares its element type.

### Added

- Added PHPStan static analysis for the package source, wired into the `lint` CI job and available as `composer stan`. The analysis passes with no baseline and no disabled rules, so any new finding fails the build.

### Changed

- Changed the `SaloonRule` constructor to take no arguments. The rule never used the injected filesystem or base path. Code that constructed it directly must drop both arguments; the documented extension point for project-specific rules is unaffected.

## v0.2.6 - 2026-07-25

### Fixed

- Fixed project graph role classification for domain-first folders by using the first recognized architecture segment, so nested Actions, Services, domain types, HTTP adapters, infrastructure, and providers participate in layer and port-bypass findings without an inner folder overriding its outer layer.
- Fixed missing strong dependency edges for class constants and enum cases while keeping `::class` and Eloquent relations weak and context-only.
- Fixed architecture context truncation metadata when the combined inspect-path list or a zero limit hides relevant files.
- Fixed Architecture Doctor incorrectly reporting generated atomic Laravel AI upgrade guides as stale while an enabled but unsupported Laravel AI profile blocks dependent resource generation.
- Fixed Architecture Planner treating enum-like text in comments, docblocks, strings, or invalid PHP as evidence of real enum declarations.
- Fixed agent installation accepting unrelated MCP servers under reserved Architecture Kit keys; valid existing JSON/TOML integrations remain byte-for-byte, while incompatible collisions now block without writes.

## v0.2.5 - 2026-07-25

### Added

- Added a deterministic static project architecture graph with evidenced strong and weak PHP dependencies across non-excluded `app/**/*.php` files.
- Added `architecture-kit:context` and the read-only MCP `architecture-context` tool so AI agents can inspect one exact symbol's role, direct dependencies, dependents, violations, files, and next guard before changing code.
- Added graph-aware `E_PORT_BYPASS`, `E_LAYER_DEPENDENCY`, and `W_NAMESPACE_CYCLE` findings with finding explanations, changed-scope support, inline suppression, baseline suppression, and agent output.

### Changed

- Changed-only audit now builds the full application graph for cross-file correctness while keeping file rules and reported graph evidence focused on changed source files.
- Ports and Adapters audit and graph rules now share one conservative role and port classifier.

## v0.2.4 - 2026-07-23

### Added

- Added read-only package upgrade planning across local atomic guides, with Composer state validation, unique multi-step route resolution, one active AI step, human CLI output, versioned agent JSON Schema, and an MCP tool.

## v0.2.3 - 2026-07-23

### Added

- Added versioned, evidence-first AI upgrade skills for `laravel/ai 0.8 -> 0.9` and `0.9 -> 0.10`, including sequential routing for `0.8 -> 0.10`, applicability checks, verification requirements, and requirement-evidence handoffs.
- Added a content-first upgrade-guide resource module that validates package/version metadata and distributes future package transitions through the existing marker-owned skill lifecycle.
- Added the verified `laravel-ai@0.10` architecture profile with participant authorization, approval resumption, and human-in-the-loop Tool guidance.

### Changed

- Laravel AI compatibility now supports `>=0.8.0 <0.11.0`; `0.11`, `1.x`, and development branches remain fail-closed.
- Install, plan, sync, doctor, Boost composition, and CI contract coverage now include versioned upgrade skills and real Laravel AI `0.10.0`/`^0.10` packages.
- CI now fails when Composer reports a security advisory for the resolved dependency set.

## v0.2.2 - 2026-07-16

### Added

- Added read-only `architecture-kit:plan` with evidence-backed architecture recommendations, requirement diagnostics, predicted managed-resource changes, human output, and a versioned `--agent` JSON schema.
- Added black-box Testbench smoke coverage for the package's real `doctor`, `audit`, and `plan` commands.

### Fixed

- Corrected the README installation contract to consistently describe Architecture Kit as a runtime dependency.
- Registered the Architecture Kit and Laravel MCP providers in the package workbench so public commands are available from the repository checkout.

## v0.2.1 - 2026-07-14

### Fixed

- Agent-mode sync now reports success only after managed resource writes complete and returns a deterministic `E_SYNC_APPLY` payload when filesystem mutation fails.
- Runtime dependency validation now rejects Architecture Kit or Laravel AI when an existing Composer lockfile places the package only in `packages-dev` or omits it from runtime `packages`.

## v0.2.0 - 2026-07-14

### Added

- Explicit, independently tested Laravel AI `0.8` and `0.9` compatibility profiles with stable generated paths and profile/version provenance.
- `architecture-kit:sync` for deterministic non-interactive regeneration, dry-run planning, agent JSON/schema output, managed-file cleanup, and preflight-before-write behavior.
- Composer inventory diagnostics covering root dependency placement, declared constraints, installed metadata, lock consistency, unsupported versions, and referenced capabilities.
- CI contract jobs for real Laravel AI boundaries, a consuming Laravel application installed with `--no-dev`, and Boost exact-once skill composition.

### Changed

- Architecture Kit must be installed in the consuming application's root runtime `require`; dev-only placement now blocks install, doctor, and sync with migration instructions.
- Laravel AI must be a direct runtime dependency whose complete constraint fits `>=0.8.0 <0.10.0`. Unknown or future lines fail closed.
- Structured response guidance uses `toArray()` or ArrayAccess. The Laravel AI 0.9 profile uses the renamed `withProviderOptions()` API where provider options are shown.
- Recurring Boost synchronization now uses normal `boost:update --no-interaction`; third-party discovery is reserved for one-time enrolment.

### Upgrade

- See `UPGRADE.md` for the runtime dependency migration, Laravel AI support matrix, profile regeneration, and Boost flows.

## v0.1.10 - 2026-07-10

### Changed

- Ports And Adapters now requires a meaningful boundary reason in PHPDoc without imposing an EN/PL format. Projects that require bilingual documentation can enforce it with an architecture-scoped custom audit rule.
- README and Composer metadata now distinguish generated guidance, deterministic audit rules, and the optional guard gate.
- CI now uses read-only permissions by default, tests both latest and lowest supported dependencies, and grants write access only to the badge update job after the full test and coverage chain succeeds.
- MCP configs, agent hook configs, the guard script, and its README are now bootstrapped once and remain developer-owned. Reinstallation and doctor preserve valid customizations instead of repairing them back to package defaults.

### Distribution

- Composer archives exclude repository artwork, the coverage badge generator, the package workbench, tests, plans, review artifacts, dependency installs, IDE metadata, and other development-only files.

### Removed

- Removed the pass-through `architecture-kit:install-hooks` compatibility command. Use `architecture-kit:install-agents --hooks` as the single hook installation interface.

## v0.1.9 - 2026-07-08

### Changed

- Replaced the Codecov README badge with a repository-local coverage badge generated from PHPUnit Clover output.
- GitHub Actions now updates only `art/coverage.svg` when coverage changes on `main`.

## v0.1.8 - 2026-07-08

### Changed

- Codecov upload no longer fails the GitHub Actions run before the repository is activated in Codecov.

## v0.1.7 - 2026-07-08

### Fixed

- Fixed Codecov upload authentication in GitHub Actions by using OIDC for the dedicated coverage job.

## v0.1.6 - 2026-07-08

### Added

- README now includes a generated project banner and package status badges for tests, coverage, Packagist, downloads, license, PHP, Laravel, and MCP.
- GitHub Actions now includes a dedicated coverage job that uploads Clover coverage to Codecov.
- Generated AI guidance now tells agents to inspect enabled Architecture Kit rules through MCP before coding.

### Changed

- MCP resource summaries now reinforce the enabled-architecture preflight requirement for agents.

## v0.1.5 - 2026-07-08

### Removed

- Removed the `ArchitectureConfig::customRules()` compatibility adapter. Use `ArchitectureConfig::customRuleSet()` for all custom audit rule access.

## v0.1.4 - 2026-07-08

### Added

- Architecture-scoped custom audit rules can now be registered under `rules.{architecture-slug}` and run only when that architecture is enabled.
- MCP enabled architecture summaries now include scoped custom audit rule basenames.
- Compact `guard --agent` output now includes suppression counters under `sup`, matching `audit --agent`.

### Changed

- PHP support metadata now requires PHP `^8.3`, matching the CI matrix.
- MCP server metadata now reports the package release version instead of `1.0.0`.
- `ArchitectureConfig::customRules()` is documented as a backward-compatible global custom rules accessor; scoped semantics live in `customRuleSet()`.

## v0.1.3 - 2026-07-07

### Fixed

- Published the namespace-correct package under a fresh immutable patch version for Packagist.

## v0.1.2 - 2026-07-07

### Fixed

- PHP namespaces now use `GracjanKubicki\ArchitectureKit` to match the package vendor.
- Generated `config/architectures.php` files now import `GracjanKubicki\ArchitectureKit\Architecture`.
- License copyright now uses `Gracjan Kubicki`.

## v0.1.1 - 2026-07-06

### Fixed

- Composer package name is now `gracjankubicki/laravel-architecture-kit` to match the publishing account.
- Saloon install no longer requires `saloonphp/rate-limit-plugin:^4.0`, which does not exist on Packagist; the constraint is now `^2.5`, the first release line compatible with Saloon 4.

## v0.1.0 - 2026-07-06

### Added

- GitHub Actions test matrix for supported Laravel and PHP versions.
- Architecture audit suppression support through inline ignores, baselines, and path excludes.
- Custom project architecture and custom audit rule extension points.
- Architecture Kit guard JSON suppression counters.
- Compact generated architecture guideline index with per-architecture summary resources.
- `architecture-kit:guidelines` command for listing summaries or expanding full rules without MCP.

### Changed

- Dropped Laravel 11 support. Supported Laravel versions are Laravel 12 and Laravel 13.
- `laravel/mcp` remains a required dependency because MCP is a core Architecture Kit integration.
- Reorganized internal `Support` classes into domain namespaces and split Eloquent Lifecycle and Saloon audit rules into focused file checks.
- `.ai/guidelines/architecture-kit.md` now renders a compact index; full generated guidelines remain available through skills, MCP, and `architecture-kit:guidelines`.
- MCP `architecture-rules` and `architecture-kit://guideline` return the full generated guideline.

### Fixed

- Compact guideline index `Folder` column now shows project default placement instead of package resource paths.
