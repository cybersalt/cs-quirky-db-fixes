# Changelog

## 🚀 Version 1.2.2 (November 2026)

### 🐛 Bug Fixes

- **Smart Search tables match Joomla's own**: The two Smart Search table fixes now recreate `finder_tokens` and `finder_tokens_aggregate` exactly as Joomla does: the `term` and `stem` columns use the collation of the `finder_terms` table's `term` column, the rest of the table uses the collation of its `language` column, and the indexes are Joomla's own. Before, the `language` column got the `term` collation. Smart Search worked either way.

## 🚀 Version 1.2.1 (November 2026)

### 🔧 Improvements

- **Updates through Joomla**: The component now gets its updates and changelog from cybersalt.com, so new versions show up under System > Update > Extensions. 1.2.0 had no update server, so sites on 1.2.0 or older need to install this version by hand once.
- **Download from cybersalt.com**: The README now points to the download on cybersalt.com.
- **Logo**: a database with a wrench badge, shown in the README and on cybersalt.com.

### 📝 Documentation

- The 1.2.0 notes below now say what was changed without describing how older versions could be misused.

## 🚀 Version 1.2.0 (November 2026)

### 🔒 Security

- **Super Users only**: The component now only opens for Super Users, including running the fixes and downloading table backups. Thanks to [Phil Taylor](https://github.com/PhilETaylor) for the pull request (#1)
- **Checked on every request**: The Super User check runs in the component's dispatcher, so it covers every view and task, with extra checks in the view and in the Run Fix and Download Backup actions
- **Menu item hidden for everyone else**: On install, and on update for sites that never set permissions for the component, Public is denied Configure and Access Administration Interface. Every user group inherits that, so only Super Users see Components > CS Quirky DB Fixes. Permissions you have already set are left alone

### 📦 New Features

- **Joomla 4.2+ support**: The same ZIP now installs on Joomla 4.2 and later, so you can repair the workflow and Smart Search tables on a Joomla 4 site before upgrading it to Joomla 5

### 🐛 Bug Fixes

- **Joomla changelog**: The changelog link in the manifest now points to a Joomla changelog XML file, so System > Manage > Extensions > Changelog works

## 🚀 Version 1.1.0 (February 2026)

### 📦 New Features

- **Fix Missing Smart Search Tokens Table**: Recreates the `finder_tokens` MEMORY table that is lost when MySQL restarts, causing "Table finder_tokens doesn't exist" errors
- **Fix Missing Smart Search Tokens Aggregate Table**: Recreates the `finder_tokens_aggregate` MEMORY table that is also lost on MySQL restart
- **Auto-detect collation**: Smart Search table fixes automatically detect the correct collation from existing `finder_terms` table to prevent collation mismatch errors

### 🔧 Improvements

- **Expanded Workflow System Restore (Fix 1)**: Now checks and creates all 4 workflow tables (`workflows`, `workflow_stages`, `workflow_transitions`, `workflow_associations`) instead of just inserting a workflow record. Creates missing tables with full schema and inserts all default records (1 workflow, 1 stage, 7 transitions)
- **Full multi-lingual support**: All user-facing strings now use Joomla language constants, including installation script messages (`script.php`), fix detail messages, and post-install UI
- **15 language translations**: Includes translations for English, Dutch, German, Spanish, French, Italian, Portuguese (Brazil), Russian, Polish, Japanese, Chinese (Simplified), Turkish, Greek, Czech, and Swedish
- **Post-install link**: Installation/update success page now shows a clickable button to open the component directly
- **Atum dark mode compatibility**: Fixed button visibility in Atum dark mode template

### 🐛 Bug Fixes

- **Removed incorrect workflow-enabled diagnostic**: Removed the "Enable Workflows" button and diagnostic since `workflow_enabled` does NOT need to be enabled for articles to save properly
- **Fixed recurring workflow issues**: Root cause identified - the `workflow_stages` and `workflow_transitions` tables were completely missing after J3-to-J4 migration, causing new articles to never receive workflow associations even after Fix 2 was applied

## 🚀 Version 1.0.0 (February 2026)

### 📦 Initial Release

- **Fix Missing Default Workflow**: Fixes the issue where NO articles appear in the Article Manager after migrating from Joomla 3 to Joomla 4 because the default workflow record is missing from the `#__workflows` table
- **Fix Missing Workflow Associations**: Fixes the issue where SOME or ALL articles don't appear in the Article Manager after migration because they lack entries in the `#__workflow_associations` table
- **Fix Missing Smart Search Menu Items**: Recreates the missing Index, Maps, Filters, and Searches submenu items under Components > Smart Search when they disappear from the administrator menu

### 🔧 Features

- **Diagnostic checks**: Each fix includes a diagnostic that shows whether the issue exists on your site before running
- **Table backup**: Download a SQL backup of affected tables before running any fix
- **Confirmation required**: Run Fix button is protected by a checkbox confirmation to ensure backups are taken
- **Status indicators**: Visual indicators show which fixes need attention (warning) vs which are already resolved (success)
