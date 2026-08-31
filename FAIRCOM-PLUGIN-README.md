# Faircom Map Plugin

Version documented: **1.3.17**  
WordPress plugin name: **Faircom Map**

## Overview

The Faircom Map plugin provides Faircom's interactive fibre coverage checker, provider results, package displays and enquiry forms. It stores fibre network providers as WordPress **Provider** records and combines several coverage sources:

- Address markers for Internect coverage.
- KML/polygon coverage files for supported providers.
- Provider API integrations where configured.
- Provider packages and enquiry forms managed through WordPress.

When a visitor selects an address, the plugin geocodes the location, determines which provider coverage sources contain that location and displays the applicable provider results.

## Main WordPress components

### Fibre Providers

The plugin registers a **Provider** content type under **Fibre Providers**. Provider records contain the configuration used by the coverage checker, including provider details, packages, coverage files, API settings and map markers.

Internect standard coverage and Internect commercial coverage should use the provider records selected in the relevant sync settings. A provider selected for an Internect sync must be marked as an Internect provider.

### General settings

The plugin's settings are available under:

**Fibre Providers → Settings**

These settings include the map page, form and package pages, Google Maps API key, map presentation, coverage messages and the Internect coverage sync tabs.

### Shortcodes

The plugin supplies the following main shortcodes:

| Shortcode | Purpose |
|---|---|
| `[faircom_fibre_map]` | Displays the interactive coverage map and address checker. |
| `[faircom_fibre_map_searchbox]` | Displays the map search box variant. |
| `[faircom_fibre_search_field]` | Displays a coverage search field. |
| `[faircom_fibre_packages]` | Displays fibre packages. |
| `[faircom_fibre_enquiry_form]` | Displays the fibre enquiry form. |
| `[provider_dropdown]` | Displays a provider selector. |
| `[provider_cards]` | Displays provider cards. |
| `[faircom_buildings_select]` | Displays the building selector. |

To create the main map page, add `[faircom_fibre_map]` to a WordPress page and select that page as the **Map page** in the plugin settings.

## Address lookup and coverage checking

The coverage checker combines Internect's stored address markers with Google Places address suggestions and the other configured coverage sources.

In the patched version:

- No address suggestions are requested or displayed for fewer than three trimmed characters.
- Clearing the address field does not display the complete Internect address list.
- Both the main map input and shortcode map input follow the same three-character minimum.
- Coverage checking occurs after the visitor selects a valid suggestion or map location.

Google supplies address and coordinate information; the plugin's provider records, markers, polygons and provider APIs determine whether coverage is available.

## Google Maps requirements

The plugin uses the Google Maps API key configured in **Fibre Providers → Settings**.

For the map and address lookup, the key must support the Maps JavaScript and Places functionality used by the site. For coverage-sheet imports, the same configured key must have the **Geocoding API** enabled because new sheet addresses are converted into latitude and longitude coordinates.

Recommended operational settings:

- Enable billing for the Google Cloud project.
- Enable the required Maps, Places and Geocoding APIs.
- Restrict the browser key to the Faircom production and staging domains.
- Restrict API access to only the APIs used by the site.
- Monitor API quota, errors and billing.

## Internect Google Sheet sync

The plugin can import standard and commercial Internect coverage addresses from public Google Sheet tabs. The two syncs are independent.

No Google Sheets API project, service account or `wp-config.php` credentials are required. The plugin converts the sharing URL into a public CSV export URL and downloads the CSV through WordPress.

### Preparing the Google Sheet

1. Open the relevant Google Sheet.
2. Ensure the first row is a header row.
3. Include a full-address column. The default heading is `Address`.
4. Optionally include `Building name` and `Marker title` columns.
5. Share the sheet as **Anyone with the link can view**.
6. Open the exact worksheet tab that should be imported.
7. Copy the complete URL from the browser.

Example tab URL:

```text
https://docs.google.com/spreadsheets/d/SHEET_ID/edit#gid=123456789
```

The `gid` identifies the worksheet tab. Copying the URL while the wrong tab is selected can import the wrong data.

The plugin accepts a normal Google Sheets sharing URL or a Google CSV export URL hosted by `docs.google.com` or `docs.googleusercontent.com`.

### Default sheet columns

| Column | Required | Behaviour |
|---|---:|---|
| `Address` | Yes | Full address sent to Google Geocoding. It is also used to identify the synced marker. |
| `Building name` | No | Defaults to the address when missing or blank. |
| `Marker title` | No | Defaults to the building name, then the address. |

The configured column names are matched case-insensitively after surrounding spaces are removed. If a sheet uses different headings, enter those exact headings in the plugin settings.

Rows without an address are ignored. Invalid or ungeocodable addresses are skipped and recorded in the skipped-address report.

### How imported markers are managed

The normalized address is the sync key. On a successful import, the plugin:

1. Downloads the selected sheet tab as CSV.
2. Compares its SHA-256 content hash with the last fully successful import.
3. Stops with **No changes** if the sheet content is unchanged.
4. Reads each valid address row.
5. Geocodes new addresses through Google.
6. Adds new sync-managed markers.
7. Updates markers previously created by the same sync key.
8. Leaves unchanged markers alone.
9. Saves a status summary and a skipped-address CSV when applicable.

The sync does **not**:

- Delete manually maintained markers.
- Delete a synced marker merely because its row was later removed from the sheet.
- Update an existing marker's coordinates when its address key has not changed; the stored location is reused.
- Save the new content hash after a partial import containing failed addresses. This allows the failures to be retried on the next sync.

Changing the text of an address changes its sync key and may create a new marker instead of updating the previous marker. Address corrections should therefore be reviewed carefully.

## Configuring standard coverage sync

Go to:

**Fibre Providers → Settings → Internect Coverage Sync → Coverage Sync**

Configure:

1. **Enable monthly sync** — enables the automatic standard coverage job.
2. **Internect provider** — select the Internect provider record that receives standard markers.
3. **Google Sheet tab URL** — paste the complete URL of the standard coverage tab.
4. **Address column** — defaults to `Address`.
5. **Building-name column** — defaults to `Building name`.
6. **Marker-title column** — defaults to `Marker title`.
7. Save the settings.
8. Run a manual sync and review the result before relying on the automatic job.

## Configuring commercial coverage sync

Go to:

**Fibre Providers → Settings → Internect Coverage Sync → Commercial Coverage Sync**

Configure:

1. **Enable monthly sync** — enables the automatic commercial coverage job.
2. **Commercial Internect provider** — select the separate provider record that receives commercial markers.
3. **Commercial Google Sheet tab URL** — paste the URL of the commercial worksheet tab.
4. Confirm that its `gid` is different from the standard tab's `gid` when both tabs are in the same workbook.
5. Configure the commercial address, building-name and marker-title headings.
6. Save the settings.
7. Run **Manual commercial sync** and review its independent status panel.

The commercial sync has its own:

- Provider destination.
- Sheet URL and column configuration.
- Change-detection hash.
- Sync status.
- Skipped-address report.
- Manual sync job.
- Automatic cron event.

A commercial sync does not update the standard sync's provider, status or change hash.

## Automatic monthly sync timing

The plugin does not use a fixed calendar day such as the first of every month.

It defines “monthly” as:

```text
30 × 24 hours = 2,592,000 seconds
```

When an enabled job has no existing scheduled event:

- Standard coverage is first scheduled approximately **one hour** after the plugin detects that it is enabled.
- Commercial coverage is first scheduled approximately **two hours** after the plugin detects that it is enabled.
- Each job then repeats every **30 days** from its scheduled timestamp.

Consequently, the calendar date can drift. For example, a job scheduled on 31 August repeats around 30 September, then 30 October, rather than always running on the last day of the month.

The WordPress cron event names are:

```text
faircom_internect_coverage_sync
faircom_internect_commercial_coverage_sync
```

### Important WordPress cron behaviour

WP-Cron is traffic-driven. WordPress normally checks due jobs when the site receives a request. If no request occurs at the scheduled time, the job runs on a later request and is therefore not guaranteed to start at the exact scheduled minute.

For a low-traffic site, configure a real server cron to call `wp-cron.php` regularly. If using a real server cron, follow the hosting provider's WordPress cron guidance and disable the default traffic-triggered WP-Cron only after the server task has been confirmed working.

The next scheduled times can be checked with a cron-management plugin such as WP Crontrol or WP-CLI:

```bash
wp cron event list
```

To show only Faircom events where the shell supports filtering:

```bash
wp cron event list --fields=hook,next_run_gmt,next_run_relative,recurrence
```

Look for the two Faircom hook names listed above.

## Running a manual sync

Manual sync is recommended:

- Immediately after initial configuration.
- After changing a sheet URL or column name.
- After adding or correcting coverage addresses.
- When the automatic job reports an error.
- Before publishing a large coverage update.

### Standard manual sync

1. Go to **Fibre Providers → Settings → Internect Coverage Sync → Coverage Sync**.
2. Save any setting changes first.
3. Select **Sync from Google Sheet**.
4. Keep the browser tab open while the batches process.
5. If the connection is interrupted, use **Resume Sync**.
6. Review the status table when the page reloads.

### Commercial manual sync

1. Open the **Commercial Coverage Sync** tab.
2. Save any setting changes first.
3. Select the commercial **Sync from Google Sheet** button.
4. Keep the browser tab open until processing finishes.
5. Review the separate commercial status table.

Manual syncs are processed in resumable AJAX batches so large sheets do not need to complete within one browser request. Progress is saved, and transient connection failures are retried automatically up to three times before the interface offers **Resume Sync**.

Running a manual sync does not reset or move the next scheduled automatic cron event.

## Understanding sync results

The status panel reports:

| Field | Meaning |
|---|---|
| Status | Success, No changes, Partially imported, In progress, Not run or failure. |
| Message | Human-readable summary or error. |
| Last Sync | Time the most recent attempt recorded its result, using the WordPress site time. |
| Rows Read | Number of valid address rows read from the sheet. |
| Added | New sync-managed markers created. |
| Updated | Existing sync-managed markers whose metadata changed. |
| Unchanged | Existing markers that required no update. |
| Failed | Addresses that could not be imported. |
| HTTP | HTTP response code from downloading the sheet. A successful download normally reports `200`. |
| Download | Size of the downloaded sheet data. |
| Duration | Time taken by the recorded sync operation. |
| Skipped Addresses | Download link for rows that failed, including the reason. |

### Result meanings

- **Success** — the sheet was imported without failed addresses, and the successful content hash was saved.
- **No changes** — the downloaded CSV has the same hash as the last fully successful import; no marker work was performed.
- **Partially imported** — valid rows were processed, but one or more addresses failed. Download and review the skipped-address CSV.
- **In progress** — a manual batch job exists and can be resumed.
- **Sync failed** — configuration, download, sheet parsing, provider validation, geocoding or database saving failed.

## Troubleshooting

### The sheet cannot be downloaded

Check that:

- The URL belongs to Google Sheets.
- The complete URL was copied from the required worksheet tab.
- The sheet is shared as **Anyone with the link can view**.
- The server can make outbound HTTPS requests to Google.
- A security plugin or hosting firewall is not blocking the request.

An HTTP `403` commonly indicates sharing or access restrictions. An HTTP `404` commonly indicates an incorrect sheet ID or unavailable document.

### The required address column was not found

Compare the sheet's first-row heading with the configured **Address column** value. Although matching is case-insensitive and ignores surrounding spaces, the wording must otherwise match.

### Addresses appear in the skipped report

Check:

- The address is complete and unambiguous.
- The Google Geocoding API is enabled for the configured key.
- Billing and quota are available.
- The key's API restrictions permit Geocoding API requests.
- The address can be located directly in Google Maps.

Correct the sheet and run the sync again.

### Automatic sync did not run at the expected time

Remember that there is no fixed day of the month. Check the actual cron timestamp with WP Crontrol or WP-CLI. Also confirm:

- The relevant **Enable monthly sync** switch is on.
- WP-Cron has not been disabled without a replacement server cron.
- The site received traffic after the event became due.
- The event exists under the expected hook name.
- The sheet URL and provider remain configured.

### Sheet changes are not imported

- Confirm that the edited worksheet tab is the same `gid` configured in WordPress.
- Save the Google Sheet and run a manual sync.
- Confirm that the result is not **No changes**.
- If only coordinates need correcting but the address text did not change, the existing stored location is reused. Change management may require correcting the marker separately or changing the address so it is geocoded as a new key.

### Coverage is missing after a successful sync

- Confirm that the correct standard or commercial provider was selected.
- Confirm that the provider is marked as Internect.
- Review the provider's read-only Internect Coverage Markers summary.
- Search for the address and inspect its stored coordinates.
- Clear page and object caches if the site uses caching.

## Operational recommendations

- Back up the WordPress database before the first import or a large sheet change.
- Test sheet changes with a small set of addresses on staging.
- Keep standard and commercial tabs clearly named and use distinct provider records.
- Do not change sheet addresses purely for formatting without understanding that the address is the sync key.
- Review skipped-address reports after every manual or automatic update.
- Monitor Google API quota and billing.
- Use a real server cron when reliable timing is important.
- Check the automatic events after plugin replacement, migration or cron cleanup.
- Keep the plugin, its compiled JavaScript bundle and maintained source files in sync when making code changes.

## Technical reference

### Primary sync implementation

```text
includes/core/internect-coverage-sync.php
```

### Sync configuration

```text
includes/acf-json/group_66c8f0a2e1b5d.json
```

### Standard sync event

```text
faircom_internect_coverage_sync
```

### Commercial sync event

```text
faircom_internect_commercial_coverage_sync
```

### Schedule interval

```php
30 * DAY_IN_SECONDS
```

This interval is a recurring 30-day duration and is not calendar-month scheduling.

