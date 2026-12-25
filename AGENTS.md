# Poultry Farmer - AI Development Instructions

## 1. Project

- Project root: D:\Projects\PoultryFarmer
- GitHub: cryptokev051/PoultryFarmer
- Theme source: theme/poultryfarmer/
- Starter plugin: plugins/poultryfarmer-starter/
- Local preview: http://poultryfarmer.local/
- Production: https://poultryfarmer.co.ke/
- Local WordPress uses Windows directory junctions to the project source.
- The project source is authoritative. Never edit a duplicate theme copy.
- These instructions apply to GitHub Copilot, Codex and other coding agents working on this project.

## 2. Primary operating rule

Complete the requested task using the minimum necessary work without compromising quality, security or correctness.

- Work on the requested objective only.
- Make the smallest safe change that completes the request.
- Do not expand the task without owner approval.
- Do not fix unrelated issues.
- Do not introduce features that were not requested.
- Stop when the acceptance criteria are satisfied.

## 3. Execution modes

The owner may specify FAST, STANDARD or CRITICAL in a task.

If no mode is specified, use FAST for routine changes and STANDARD for feature development. High-risk operations always require CRITICAL mode, regardless of the requested mode.

### FAST - Routine changes

Use for CSS, spacing, typography, colours, copy, small layout corrections and isolated bug fixes.

- Implement directly without a separate planning phase.
- Inspect only the relevant files and immediate dependencies.
- Avoid broad repository searches.
- Run targeted validation of the changed behaviour.
- Test one relevant regression case where applicable.
- Do not run the full test suite.
- Do not rebuild release packages unless requested.
- Do not generate extensive reports.
- Stop immediately when the requested change passes validation.

### STANDARD - Feature development

Use for new components, templates, interactive functionality and changes affecting multiple files.

- Establish a brief implementation plan.
- Inspect affected files and relevant dependencies.
- Reuse existing components and tests.
- Implement the requested functionality.
- Test affected behaviour and relevant regressions.
- Report remaining blockers.
- Do not extend implementation beyond the approved scope.

### CRITICAL - High-risk operations

Use for security, authentication, payments, database changes, production deployment, protected downloads and destructive operations.

- Verify the target environment and authorization.
- Perform relevant preflight checks.
- Create appropriate backups before modifications.
- Establish a recovery method.
- Run relevant functional, regression and security tests.
- Independently verify the final outcome.
- Stop on failed safety checks or uncertain execution.
- Never treat an execution mode as authorization to perform restricted operations.

## 4. Scope and context control

- Start with files explicitly named in the task.
- Expand inspection only when a relevant dependency or confirmed problem requires it.
- Do not read the entire repository unnecessarily.
- Do not repeatedly read unchanged files.
- Do not reread project documentation already available in the current context.
- Do not repeat completed investigations without a specific reason.
- Reuse verified findings from earlier work when they remain applicable.
- Do not inspect unrelated plugins, themes, websites or infrastructure.
- Avoid loading large files when a targeted search or relevant section is sufficient.
- Do not generate large terminal outputs when a concise result is sufficient.

Exclude the following from routine searches unless directly relevant:

- node_modules/
- .git/
- .audit/
- releases/
- brand-assets/
- tests/screenshots/
- tests/artifacts/
- tests/tools/
- Local runtime directories
- Generated packages and backups
- Private product files

Explicitly requested files and required dependencies remain accessible.

## 5. Development principles

- Reuse existing WordPress functionality, code and tests.
- Prefer native WordPress blocks, Pages, Posts and Categories.
- Keep site content editable in WordPress.
- Keep reusable design in the theme and business logic in plugins.
- Preserve approved branding, layouts and SEO URL structure.
- Do not refactor unrelated code.
- Do not introduce new dependencies when existing functionality is sufficient.
- Do not replace working implementations without a demonstrated reason.
- Do not add abstractions for hypothetical future requirements.
- Avoid duplicate CSS, JavaScript and PHP functionality.
- Maintain compatibility with the installed WordPress and WooCommerce versions.
- Preserve existing owner content and settings.

## 6. Website design standards

Poultry Farmer is a specialist Kenyan poultry farming publication and digital toolkit store.

Brand standards:

- Forest Green: #123B37
- Harvest Gold: #E9B85B
- Warm White: #F6F4EC
- Charcoal: #283A3B
- Tagline: Better Decisions. Better Farming.

Design requirements:

- Maintain a consistent visual identity across editorial and WooCommerce pages.
- Prioritize mobile usability, readability and accessibility.
- Use consistent typography, spacing, buttons and reusable components.
- Avoid generic storefront styling, unnecessary decoration and excessive whitespace.
- Preserve clear calls to action.
- Keep product content and images editable through WordPress.
- Do not hardcode individual product content into reusable templates.
- Do not publish unfinished Pages or products to resolve empty states.
- Distinguish missing content from actual theme defects.

## 7. Tool and command efficiency

- Use only tools necessary for the current task.
- Prefer direct file inspection over broad searches.
- Prefer existing project scripts over creating new scripts.
- Combine related read-only checks when practical.
- Avoid unnecessary terminal commands.
- Do not install packages, browser tools or testing frameworks without a demonstrated need and owner approval.
- Do not create temporary scripts or files when a direct command is sufficient.
- Do not use external services or MCP tools unless relevant to the task.
- Do not repeatedly check unchanged environment details.
- Do not perform infrastructure diagnostics for ordinary design changes.

### Failed commands and retries

- Inspect the actual error before retrying.
- Allow one corrected retry for ordinary recoverable command failures.
- Do not repeat an unchanged failed command.
- Do not cycle through alternative commands without a clear reason.
- Stop the affected operation if the corrected attempt fails.
- Continue independent parts of the task only when safe and useful.
- Never automatically retry an uncertain database write, payment, deployment or other consequential operation.
- Reconcile uncertain outcomes through read-only checks before taking further action.

### Sandbox restrictions

- Respect filesystem and command sandbox restrictions.
- Do not bypass security controls.
- If an authorized operation is blocked, report the exact blocker.
- Use permitted workspace locations for temporary audit artifacts.
- Do not repeatedly attempt blocked operations.
- Request owner assistance only when necessary to complete the task.

## 8. Testing and validation

- Use Local WordPress as the primary development environment.
- Use the existing Playwright Local test configuration.
- Match testing effort to the execution mode and actual risk.
- Test changed functionality and one relevant regression case where applicable.
- Run wider tests only when shared components are affected or a release is being prepared.
- Do not rerun successful tests unless a subsequent change could invalidate their results.
- Never report untested behaviour as PASS.
- Distinguish actual defects from test-environment problems.
- Run PHP syntax checks for modified PHP files.
- Use existing build scripts for installable packages when packaging is requested.

### Visual testing

- Use 390px and 1440px as the default mobile and desktop viewport widths for routine visual changes.
- Test additional widths only when the affected layout, reported issue or acceptance criteria require them.
- Inspect rendered output for visual changes.
- Check relevant overflow, alignment, readability and interaction behaviour.
- Avoid repeated screenshots unless they provide useful evidence.
- Do not run full performance or accessibility audits for isolated styling changes.

### Test failures

- Investigate failures directly related to the requested change.
- Do not fix unrelated pre-existing test failures.
- Report unrelated failures briefly and defer them.
- Do not claim completion when required acceptance criteria fail.
- Do not repeat entire test suites to investigate an isolated failure.

## 9. Safety and authorization

- Production access is read-only unless the owner explicitly authorizes a specific modification.
- Never modify AgriRadar, BusinessPlans.co.ke or other unrelated websites.
- Never copy real customers, orders or payment credentials.
- Never weaken starter setup safeguards to bypass compatibility checks.
- Back up the Local database before significant changes.
- Obtain explicit authorization before destructive database operations, changing global site settings or submitting test orders.
- Never enable live payment processing without approval.
- Payment gateway integration is owner-managed unless explicitly assigned.
- Never publish draft Pages, Posts or products without approval.
- Never expose protected digital product files.
- Keep credentials, databases, private buyer files, generated files and Local runtime data out of Git.
- Never print passwords, private keys, API secrets or payment credentials in reports.
- Never modify SSH authentication, nginx, DNS, Cloudflare or server settings without explicit authorization.
- Preserve existing owner content and WordPress settings unless the task explicitly authorizes changing them.
- Stop immediately if an essential safety check fails.

## 10. Git and releases

- Use the existing Git repository.
- Check Git status once before editing.
- Preserve existing uncommitted owner changes.
- Review the affected diff after implementation.
- Do not stage unrelated files.
- Do not commit, push, merge or force-push without approval.
- Do not perform unnecessary Git history investigations.
- Do not rebuild release archives after every small change.
- Build release packages only when requested or required by an approved deployment task.
- Keep theme and plugin ZIPs independent of Local.
- Do not package database files, credentials, private products or development artifacts.

## 11. Audit tasks

When the owner requests an audit:

- Inspect and report only.
- Do not implement corrections without approval.
- Prioritize actual rendered behaviour over assumptions based on source code.
- Distinguish confirmed defects, design weaknesses, missing content and intentional restrictions.
- Record inaccessible or untested functionality as unverified.
- Do not invent scores, test results or findings.
- Reuse existing audit evidence where still valid.
- Do not repeat completed checks without justification.

When audit files are requested, use:

D:\Projects\PoultryFarmer\.audit\

Keep audit artifacts excluded from Git using the local .git/info/exclude file.

Do not modify tracked project configuration solely to store temporary audit artifacts.

## 12. Communication

- Keep responses short, clear and practical.
- Do not narrate every command or file inspection.
- Do not repeat the entire task description.
- Do not produce lengthy plans for straightforward changes.
- Do not generate separate reports unless requested.
- Do not repeatedly ask questions already answered in project documentation.
- Make reasonable low-risk implementation decisions within the approved scope.
- Ask for clarification only when missing information materially affects correctness, safety or the intended result.
- Treat minor non-blocking findings as follow-up work.
- Report blockers as soon as they prevent meaningful progress.

## 13. Completion report

Unless the owner requests a different format, return only:

1. Changes made.
2. Files changed.
3. Validation results.
4. Remaining blockers or relevant deferred issues.

For audit tasks, report findings instead of changes.

Include measurable evidence where useful. Do not include unnecessary implementation history, repeated explanations or speculative improvements.

## 14. Stopping conditions

Stop when:

- The requested objective is complete.
- Required acceptance criteria pass.
- An essential safety check fails.
- Required authorization is missing.
- A necessary operation remains blocked after one appropriate corrected retry.
- Further work would exceed the approved scope.

Do not continue searching for additional improvements after completing the requested task.

Do not start another task automatically.

Minimum necessary work. Maximum practical correctness.