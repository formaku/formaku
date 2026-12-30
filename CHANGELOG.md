# Changelog

## Unreleased

- Groundwork for offers on customer requests: three new tables, their models and `OfferCalculator`, which works out net, discount, VAT per rate and gross in integer minor units. Nothing in the panel, the portal or the API uses them yet.
- One new migration adds `formaku_offers`, `formaku_offer_versions` and `formaku_offer_decisions`. Existing tables stay unchanged. `formaku:doctor` checks the new tables.

## 0.1.0-alpha.86 — 2026-12-28

- The sign-in, registration, password and e-mail confirmation pages are available in English. A link next to the heading switches the language, and Polish stays the default. The browser remembers the choice in the `formaku_locale` cookie, and the panel uses the same one, so both open in one language. A panel language chosen earlier is kept.
- The menu and footer of public pages in other languages than Polish have English names for screen readers.
- No new migrations since alpha.85. Refresh the panel assets. To show the sign-in and password messages in the chosen language, existing starter installations must copy the changes to `routes/web.php`.

## 0.1.0-alpha.85 — 2026-12-25

- The panel has a new look with one grouped menu. **Build** and the other project tools are always in the menu of users who may build, so the switch between two modes is gone. On a phone the menu opens from a button.
- The overview lists the records changed last and shows, for each collection, unpublished pages, newer drafts, scheduled pages and the number of records in each workflow state. The menu counts new requests and pages with a newer draft.
- Search the panel with **⌘K** or **Ctrl K**. The search opens screens, collections and records from every collection the user can read, and starts a new record. **⌘S** or **Ctrl S** saves the draft.
- The page editor keeps saving and publishing in view while you scroll. Sections can be folded, new sections are chosen from described tiles, the address is suggested from the title, and long text fields grow with the text.
- Block fields have readable names, such as **Heading** instead of `title`. The cards block takes its collection from a list instead of a number.
- The media library accepts several files at once and files dropped on it. Public images without a description are marked.
- The panel has a dark theme, switched in the header and remembered by the browser, and a sign-out button. Published pages and the customer portal keep the theme of the site.
- The customer portal shows requests by title with a readable state and date, highlights the shared reply and has a sign-out button. Sign-in, registration and password forms were redesigned with it.
- After signing in, every account without access to the panel opens the portal. Earlier an account with the configured `customer` role was sent to the panel and saw a 403 error.
- Clicking the text of a formatted text field no longer turns on bold.
- The panel API has two new endpoints: `GET /formaku/api/v1/overview` and `GET /formaku/api/v1/find?label=…`. Both respect collection access and field permissions.
- Workflow buttons in the panel carry the state key in `data-state`. Automated tests that looked for the key in the button text should use the attribute.
- To show the sign-out button, a host application needs a `POST` route named `logout`. The starter now names its route.
- No new migrations since alpha.84. Refresh the panel assets. Existing starter installations must copy the changes to `routes/web.php`.

## 0.1.0-alpha.84 — 2026-12-24

- The starter builds password reset links from `APP_URL`. Earlier the link used the `Host` header of the request, so behind a proxy that forwards any host name a stranger could have a reset link sent that pointed to their own domain.
- The starter reads the address of its reverse proxy from `TRUSTED_PROXIES`, and the Compose stack trusts private networks by default. Earlier all visitors behind the proxy shared one address, so ten login attempts per minute blocked login for everybody, and session cookies were sent without the `Secure` flag. `X-Forwarded-Host` is not trusted.
- Login, registration, password, portal and AI requests each have their own limit. Earlier they shared one counter.
- Changing the password ends the other sessions of the account in the starter. A password reset also removes the assistant connection.
- Portal notifications are not sent to an e-mail address that its owner has not confirmed, if the user model implements `MustVerifyEmail`.
- No new migrations since alpha.83. Existing starter installations must copy the changes to `bootstrap/app.php`, `config/trustedproxy.php`, `routes/web.php` and `AppServiceProvider`.

## 0.1.0-alpha.83 — 2026-11-27

- The **Extensions** section shows a button for each row action of a resource. The button opens a dialog with the values of the row and the remaining fields of the action. After confirmation the dialog shows the returned data and the list is read again. Earlier a row action could only be called through the API.
- If an action refuses the row with a 4xx response, the dialog shows the message of that response.
- The bootstrap API lists, with each row action, the fields the panel asks for.
- On the **Extensions** screen the action form appears together with the first page of the resource list, and the list stays in place while it is read again. Earlier the form moved down when the list arrived, so a click aimed at **Run action** could miss the button.
- No new migrations since alpha.82. Refresh the panel assets.

## 0.1.0-alpha.82 — 2026-11-26

- The panel shows its menu and dashboard once it has the signed-in user's collections and permissions, and a loading message until then. Earlier it drew them first and they grew when the data arrived, so a click aimed at **Releases** or **Settings** could land on a collection.
- If the panel cannot load that data, it shows the reason returned by the API and a **Try again** button.
- No new migrations since alpha.81. Refresh the panel assets.

## 0.1.0-alpha.81 — 2026-11-26

- Check the saved draft before publishing for image alt text, incomplete links, heading structure, missing SEO descriptions, and unpublished language versions. The report identifies the checked revision.
- Build a B2B quote-request portal from an editable template or an AI proposal, review configuration changes and preview service pages before activating the form.
- Share a saved staff reply with the customer, run portal acceptance checks, and transfer versioned configurations between installations.
- Run `php artisan formaku:doctor --json` to read installation diagnostics in CI and deployment scripts. Its `errors` field gives the reason for each failed check. The Composer archive check verifies the JSON result and exit codes on complete and incomplete databases.
- Composer hosts can schedule `formaku:notify` to deliver portal notifications, which only the starter did before. An event whose record or owner no longer exists is closed. Earlier it was queued again every minute and could keep newer notifications from being sent.
- The starter's scheduler locks expire after five minutes. A run killed before releasing its lock no longer stops scheduled publication and notifications for a day.
- Extension resources can offer actions for a single row through `POST /formaku/api/v1/extensions/resources/{resource}/actions/{action}`. The row is looked up through the resource's own query.
- Saving a draft validates the settings of extension blocks against their panel schema and the optional `ValidatedBlockType` rules. A published page skips a block whose extension is no longer installed and reports it to the application's exception handler.
- Managed installations can bind one merchant to a hostname and a dedicated database, session cookie, cache, queue and file storage with `FORMAKU_MERCHANT_ID` and `FORMAKU_MERCHANT_HOST`.
- The deployment guide describes monitoring of the running services with the optional Formaku Monitor package and its host probe.
- Upgrade with the two new migrations, which add the agency deployment and portal project tables, and refresh the panel assets. Existing tables are unchanged.
- Before reverting to alpha.80 on an installation with an activated B2B portal, read the rollback note in the deployment guide. Alpha.80 shows saved replies to the customer without the sharing step.

## 0.1.0-alpha.80 — 2026-11-13

- `formaku:doctor` reports missing CMS tables even when migration history is complete.
- CI restores a synthetic encrypted backup and verifies the recovered page and media download.
- Composer release checks verify detection and recovery of a missing editor chunk.
- No new migrations since alpha.79.

## 0.1.0-alpha.79 — 2026-11-13

- The installation check verifies all published panel assets, including editor chunks and fonts.
- The Compose test waits for the existing scheduler container to become healthy after restarting it.
- No new migrations since alpha.78.

## 0.1.0-alpha.78 — 2026-11-13

- The manual CI check for a published image verifies runtime observation with a real Compose stack, including scheduler interruption and recovery.
- No new migrations since alpha.77.

## 0.1.0-alpha.77 — 2026-11-13

- Open the configured GitHub Actions runtime status workflow directly from Releases, including before any observation has been recorded.
- No new migrations since alpha.76.

## 0.1.0-alpha.76 — 2026-11-13

- Read the recorded host runtime observation from the latest manual GitHub Actions run in the Releases panel.
- No new migrations since alpha.75.

## 0.1.0-alpha.75 — 2026-11-13

- The manual runtime status workflow publishes a JSON artifact scoped to its exact run and attempt, with the observation time and the verified image when available.
- No new migrations since alpha.74.

## 0.1.0-alpha.74 — 2026-11-12

- Read the current runtime status and verified active image from a manual GitHub Actions workflow using the host's restricted SSH dispatcher.
- No new migrations since alpha.73.

## 0.1.0-alpha.73 — 2026-11-12

- Operators can use the host controller's read-only runtime command to verify the image and health of the web, queue worker, and scheduler after deployment or rollback.
- No new migrations since alpha.72.

## 0.1.0-alpha.72 — 2026-11-12

- Record creation controls and the AI proposal collection picker reflect whether the user can edit all required collection fields.
- No new migrations since alpha.71.

## 0.1.0-alpha.71 — 2026-11-12

- AI proposal review lists the editable required fields left empty in the selected collection so editors can fill them before saving the draft.
- No new migrations since alpha.70.

## 0.1.0-alpha.70 — 2026-11-12

- AI page proposals with an invalid block map fail the generation task. Valid proposals preserve block order in review and in the new draft.
- No new migrations since alpha.69.

## 0.1.0-alpha.69 — 2026-11-12

- Configure separate output token limits for OpenAI and Gemini page proposals. The default is 3000 tokens per request.
- Claim queued AI tasks atomically so competing workers cannot send the same proposal request twice.
- No new migrations since alpha.68.

## 0.1.0-alpha.68 — 2026-11-12

- Find your own requests by exact number and combine the lookup with the state filter. The request history shows subjects you can read.
- No new migrations since alpha.67.

## 0.1.0-alpha.67 — 2026-11-12

- Set the order of selected customer portal fields from the collection builder. Subject and Description remain first.
- No new migrations since alpha.66.

## 0.1.0-alpha.66 — 2026-11-12

- Configure the file count, maximum size and allowed formats for customer request attachments. The portal displays and enforces the selected policy.
- Read the host controller’s latest record for a deployment attempt through a status-only GitHub Actions workflow.
- Run the reference performance benchmark with fixed per-service limits totaling 2 vCPU and 4 GiB.
- No new migrations since alpha.65.

## 0.1.0-alpha.65 — 2026-11-12

- Check the GitHub Actions receipt for a deployment attempt in Releases. The panel shows the SSH exit code and the verified host observation separately, with rollback details when available.
- No new migrations since alpha.64.

## 0.1.0-alpha.64 — 2026-11-12

- Compare the saved draft with the current published revision through the paired website assistant. The read-only tool returns changed fields and the record version for review before publication.
- No new migrations since alpha.63.

## 0.1.0-alpha.63 — 2026-11-12

- Review an AI page proposal and choose a collection where you can create pages. Applying the proposal opens an unsaved draft.
- Preserve local edits when the user declines to leave the editor.
- No new migrations since alpha.62.

## 0.1.0-alpha.62 — 2026-11-12

- Compare a historical revision with the saved draft from the revision history. The comparison shows changed fields the signed-in user can read.
- No new migrations since alpha.61.

## 0.1.0-alpha.61 — 2026-11-12

- Index revision history by record and revision ID on PostgreSQL and SQLite.

## 0.1.0-alpha.60 — 2026-11-12

- Add and edit registered custom blocks in the page editor, including blocks that accept nested content.
- No new migrations since alpha.37.

## 0.1.0-alpha.59 — 2026-11-12

- Choose registered field types in the collection builder and edit their values in the panel using supported controls.
- No new migrations since alpha.37.

## 0.1.0-alpha.58 — 2026-11-12

- Register custom collection field validation rules and expose optional field and block metadata through the bootstrap API.
- Render nested content in custom layout blocks while preserving public visibility rules and the existing extension interfaces.
- No new migrations since alpha.37.

## 0.1.0-alpha.57 — 2026-11-12

- Browse saved revisions 25 at a time. Preview or restore a revision from any page.
- The editor loads the current draft without downloading the full revision history.
- No new migrations since alpha.37.

## 0.1.0-alpha.56 — 2026-11-12

- Open a saved record from a panel link or refresh the editor to reopen the same record. Existing collection and record access rules apply.
- Open a saved content or data record in a new tab directly from the editor.
- No new migrations since alpha.37.

## 0.1.0-alpha.55 — 2026-11-12

- A draft save conflict preserves local edits and pauses automatic and manual saves.
- Download the locally edited form values as JSON, or load the current server draft after confirmation to resume saving.
- The first field edit reliably starts autosave for an existing draft.
- No new migrations since alpha.37.

## 0.1.0-alpha.54 — 2026-11-12

- Preview a saved content revision in a new tab from revision history. The preview respects current access and field permissions.
- Opening revision history preserves unsaved editor changes.
- No new migrations since alpha.37.

## 0.1.0-alpha.53 — 2026-11-12

- Withdraw a published page from the editor while keeping its saved draft and revision history.
- Withdrawing a publication also cancels its scheduled publication. The record can be published again from its saved draft.
- No new migrations since alpha.37.

## 0.1.0-alpha.52 — 2026-11-12

- Filter content by publication status, including unpublished records and published records with a newer saved draft.
- Use the same publication filter to find scheduled records. Row badges show the publication status and whether a newer draft exists.
- The release workflow tests the Composer archive in Laravel before publication. No new migrations since alpha.37.

## 0.1.0-alpha.51 — 2026-11-12

- Find content drafts and data records by a fragment of the current title or name. Search respects field permissions and can be combined with workflow state and scheduled publication.
- No new migrations since alpha.37.

## 0.1.0-alpha.50 — 2026-11-12

- Filter collection records by workflow state. The panel keeps the filter when changing pages and returning from the editor.
- Combine the state filter with scheduled publication and see the workflow state alongside the publication badge.
- No new migrations since alpha.37.

## 0.1.0-alpha.49 — 2026-11-12

- Find scheduled content drafts in the collection list. The panel shows their publication times and keeps the selected filter when returning from the editor.
- Browse additional pages of records in the panel. The scheduled filter includes overdue drafts and orders them by earliest publication time.
- New tagged releases run an installation check in the public image by digest before publication.
- No new migrations since alpha.37.

## 0.1.0-alpha.48 — 2026-11-12

- Run `php artisan formaku:doctor` to check Formaku migrations, the panel guard and authorization callback, and the published JavaScript and CSS.
- The read-only check reports disabled public routes for information and returns a nonzero exit code when an installation check fails.
- No new migrations since alpha.37.

## 0.1.0-alpha.47 — 2026-11-12

- Scheduled publishing reports how many drafts were published, skipped after a concurrent change, or failed. A publication error returns a nonzero exit code after the remaining drafts have been processed.
- No new migrations since alpha.37.

## 0.1.0-alpha.46 — 2026-11-12

- Laravel hosts can schedule the `formaku:publish-scheduled` Artisan command when they install Formaku through Composer. The starter already runs it every minute.
- The command processes due drafts in batches and keeps version checks for drafts edited or cancelled during a run.
- No new migrations since alpha.37.

## 0.1.0-alpha.45 — 2026-11-12

- The editor shows the scheduled publication time in the browser’s local time and lets publishers cancel it without changing the draft.
- Scheduling preserves the intended instant when an API client sends a date with a time-zone offset.
- No new migrations since alpha.37.

## 0.1.0-alpha.44 — 2026-11-12

- Customers can filter their own request history by state. The filter is retained when moving between pages.
- No new migrations since alpha.37.

## 0.1.0-alpha.43 — 2026-11-12

- Show one set of pagination controls in the public catalog and customer portal. Narrow screens show previous and next links, and wider screens show page numbers and the result count.
- No new migrations since alpha.37.

## 0.1.0-alpha.42 — 2026-11-12

- Compile the bundled Tailwind and daisyUI stylesheet from the CMS runtime templates and renderer. Unrelated repository files no longer affect the generated CSS.
- CI checks that adding a utility-like token outside the CMS sources leaves the generated stylesheet unchanged. No new migrations since alpha.37.

## 0.1.0-alpha.41 — 2026-11-12

- The deploy workflow summarizes the host status for the requested release UUID and image digest, including the rollback outcome and completed backup when available.
- A restricted SSH status command reads the matching deployment without acquiring the deployment lock. The workflow keeps the original deployment exit code.
- No new migrations since alpha.37.

## 0.1.0-alpha.40 — 2026-11-12

- Record the outcome of a failed host deployment and make the current status readable during deployment. The controller attempts to bring the previous image back once and waits for Compose health checks.
- Keep finalized encrypted backups and their identifiers when deployment fails. The controller rejects reuse of a release UUID with an existing backup.
- No new migrations since alpha.37.

## 0.1.0-alpha.39 — 2026-11-12

- Published Docker images carry Formaku OCI metadata, including the source repository, exact commit and release version. The workflow verifies these labels on the public AMD64 image by digest.
- Corrected the Composer upgrade guide to identify alpha.37 as the release that introduced the request attachments table. No new migrations since alpha.37.

## 0.1.0-alpha.38 — 2026-11-12

- Set a site name and choose a public image as the logo in Menu and footer settings. The shared header applies these settings to public pages and draft previews.
- Clear the name and logo to restore the default Formaku header. No new migrations since alpha.37.

## 0.1.0-alpha.37 — 2026-11-12

- Enable private attachments in the customer request model. Customers can send up to three PDF, JPEG or PNG files of up to 5 MiB each.
- Owners and staff with access to the request can download the files from its details.
- Apply the new request attachments table migration when upgrading.

## 0.1.0-alpha.36 — 2026-11-12

- Choose additional request fields in the model editor. The customer portal validates configured fields and shows saved values on the owner's request detail.
- Supports text, numbers, dates, yes/no values and select lists. Collection and field permissions apply.
- No new database migrations since alpha.30.

## 0.1.0-alpha.35 — 2026-11-12

- Choose host-configured or custom roles in the collection model. Add and remove individual collection rules and choose suggested roles for field permissions.
- New collection rules start with no access until a scope is selected. The editor distinguishes an empty restricted rule set from default collection access.
- No new database migrations since alpha.30.

## 0.1.0-alpha.34 — 2026-11-12

- Configure read and write permissions by role on individual fields. Record lists, history and previews respect field access. Saving or restoring drafts preserves protected values.
- Apply field rules in related workflows including templates, media usage, portal submissions and assistant pairing.
- Keep desktop navigation scrollable when collections exceed the viewport.
- No new database migrations since alpha.30.

## 0.1.0-alpha.33 — 2026-11-12

- Respect private title, name and block fields in public page output, catalogs and cards. Public pages use a visible name or URL slug when the title is private.
- Hide public collections whose URL slug field is private. The model editor can make a collection non-public or mark its slug public. Stored drafts and revisions are preserved.
- No new database migrations since alpha.30.

## 0.1.0-alpha.32 — 2026-11-12

- Expose selected Laravel resources and actions in the Formaku panel. The host app opts in per extension, supplies an authorization callback, and declares the visible columns or input fields.
- No new database migrations since alpha.30.

## 0.1.0-alpha.31 — 2026-11-12

- On Composer upgrades, `php artisan formaku:install` removes stale compiled Formaku Blade templates. Host application views stay cached.
- No new database migrations since alpha.30.

## 0.1.0-alpha.30 — 2026-11-12

- Link independently edited language versions of public pages. Published groups show a language switcher and reciprocal `hreflang` links.
- Apply the translation links migration before starting the updated CMS.

## 0.1.0-alpha.29 — 2026-11-12

Choose the Formaku, Blue, or Plum color accent in website settings. The accent applies to public pages and draft previews and adapts to light, dark, and system themes. This release adds no database migrations.

## 0.1.0-alpha.28 — 2026-11-12

The website theme can follow each visitor's system preference. This applies to public pages and draft previews. The Light and Dark choices still set an explicit theme. This release adds no database migrations.

## 0.1.0-alpha.27 — 2026-11-12

Draft edits made while the editor finishes a request are queued for autosave when it is ready. This includes removing a block during the refresh after publication. This release adds no database migrations.

## 0.1.0-alpha.26 — 2026-11-12

Undo the most recent block removal while editing a page draft, including after an autosave. The restored block keeps its nested content and media references. Publish the draft to apply the restoration to the public page. This release adds no database migrations.

## 0.1.0-alpha.25 — 2026-11-12

Move page blocks between the page level, containers, and columns. The editor shows valid destinations and places the moved block last in the selected list, preserving its content and nested blocks. This release adds no database migrations.

## 0.1.0-alpha.24 — 2026-11-12

Duplicate a block in the page editor, including a container or columns with their nested blocks. The copy appears after the source block and can be edited independently. Image blocks in the copy reference the same media files. This release adds no database migrations.

## 0.1.0-alpha.23 — 2026-11-12

Install `formaku/cms` in an existing Laravel 13 application from the Composer ZIP and SHA-256 checksum attached to the release. The archive includes the compiled panel and third-party license notices. Panel fonts now load relative to the published CSS, including under `/vendor/formaku/`. This release adds no database migrations.

## 0.1.0-alpha.22 — 2026-11-11

Refresh a requested image build in Application releases to see its status and open the matching GitHub Actions run for the digest. Refreshing status does not dispatch a build or deploy the image. This release adds no database migrations.

## 0.1.0-alpha.21 — 2026-11-11

The assistant adapter uses same-site public product paths for product calls to action when a compatible Commerce storefront provides them. The catalog reference remains the fallback. This CMS release adds no database migrations.

Pushing an alpha tag after successful CI on main now builds and verifies a public GHCR image and publishes a GitHub prerelease with its digest.

## 0.1.0-alpha.20 — 2026-11-11

Use the downloaded adapter with `update` and the existing Formaku endpoint to replace the local adapter while keeping the connection and token. The assistant can list published Commerce categories and filter catalog variants by category slug when the host exposes those public endpoints. This CMS release adds no database migrations.

## 0.1.0-alpha.19 — 2026-11-11

A paired assistant reads the public Commerce v2 variant catalog when the host exposes it. Each item keeps the product ID and includes a separate variant ID, optional label, price, and availability. Older installations still use the public v1 catalog. Catalog requests omit the CMS token. This CMS release adds no database migrations.

## 0.1.0-alpha.18 — 2026-11-11

A paired assistant can list and reuse public images referenced by current published revisions in its collection. Draft-only, historical, private, and out-of-collection images are excluded. Assistant draft validation and saves reject nested block lists that the renderer cannot show in full. This release adds no database migrations.

## 0.1.0-alpha.17 — 2026-11-11

Paired assistants can validate drafts made with built-in blocks before saving, return a draft preview path, and reuse page templates from the paired collection. When the host exposes the public Commerce catalog, the MCP adapter can read products without sending the CMS token. Pairing can print configuration for other stdio MCP clients. This release adds no database migrations.

## 0.1.0-alpha.16 — 2026-11-11

The CMS panel can switch between Polish and English. The selected language is remembered in the browser. Content, collection names, and custom field labels retain their original language. This release adds no database migrations.

## 0.1.0-alpha.15 — 2026-11-11

Administrators can save a draft’s blocks as a template for its collection. Editors with permission to create records can copy the blocks into a new draft, then edit and publish it through the normal workflow. A migration creates the templates table. Bilingual Laravel extension guides include runnable examples for blocks, resources, and actions.

## 0.1.0-alpha.14 — 2026-11-11

Administrators can choose a light or dark theme for public pages and draft previews in **Ustawienia → Menu i stopka**. Existing site settings default to the light theme.

## 0.1.0-alpha.13 — 2026-11-11

Administrators can configure and reorder header and footer links and set plain footer text. Saving applies the configuration to the shared site layout. The new migration preserves the default header.

## 0.1.0-alpha.12 — 2026-11-11

Public image blocks can serve 480 px and 960 px WebP variants without upscaling. The original URL remains available. Generate variants for existing public images with `php artisan formaku:media-variants`.

## 0.1.0-alpha.11 — 2026-11-11

The media library shows where a file appears in current drafts and published revisions that the user can read. An upgrade migration indexes existing references from record fields and image blocks.

## 0.1.0-alpha.10 — 2026-11-11

Media fields in record forms can select an existing file by name and visibility from the paginated library. Selecting a file keeps its current access permissions.

## 0.1.0-alpha.9 — 2026-11-11

Record forms can select related records across multiple pages. The chooser shows only records the user can read, omits private titles and names, and keeps pending selections when switching pages.

## 0.1.0-alpha.8 — 2026-11-11

Image blocks can pick public images by filename and thumbnail from a paginated library, including inside containers and columns. Existing image assignments and captions carry over.

## 0.1.0-alpha.7 — 2026-11-11

The media library lets staff edit filenames and alternative text and browse files beyond the first page. A public image's updated alternative text appears on pages that already use it.

The record list waits for refreshed data before opening another draft after a save.

## 0.1.0-alpha.6 — 2026-11-11

The page editor can add, reorder and remove nested blocks inside containers and columns. New layouts can stack blocks or use two or three responsive columns. Layouts saved without a setting keep their automatic grid.

## 0.1.0-alpha.5 — 2026-11-11

The editor shows the saved draft in an embedded page preview at desktop, tablet and phone widths. The preview uses the public renderer and the saved draft's SEO metadata.

## 0.1.0-alpha.4 — 2026-11-11

Publishing a public page under a new slug now redirects its former URL directly to the current one. Existing installations need the slug redirects migration.

## 0.1.0-alpha.3 — 2026-11-11

Public content collections can map text fields to the SEO title and description. Public pages use the published revision and omit private fields and blank descriptions.

The starter serves an XML sitemap of published pages. Larger sites receive an index of sitemap parts.

## 0.1.0-alpha.2 — 2026-11-11

Site assistant pairing for a selected public content collection. The assistant can work with versioned drafts and can publish only when the administrator grants that permission. Back up existing installations and run `php artisan migrate --force` before starting the updated services. The migration adds two connection tables.

Docker Compose now checks the queue worker and scheduler processes separately from the web service, so the full stack can start with `docker compose up --wait`.

## 0.1.0 alpha — 2026-11-04

Initial Laravel package and starter; versioned collections, draft publication, browser admin, basic page blocks, customer requests, provider adapters and Docker/CI scaffolding. See docs/STATUS.md for remaining v1 work and evidence.
