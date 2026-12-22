# CS Quirky DB Fixes

<img src="https://www.cybersalt.com/images/extensions/logos/cs-quirky-db-fixes.svg" alt="CS Quirky DB Fixes logo" width="120" height="120" align="right" />

A Joomla 4/5/6 component that provides fixes for quirky database problems that occur from time to time, particularly after migrations from Joomla 3 to Joomla 4.

The same installation ZIP installs on Joomla 4.2+, Joomla 5, and Joomla 6. Install it on a stuck Joomla 4 site to repair the workflow and Smart Search tables that block a clean upgrade to Joomla 5.

## Features

- **Diagnostic checks** - Each fix includes a diagnostic that shows whether the issue exists on your site
- **Table backup** - Download a SQL backup of affected tables before running any fix
- **Safe execution** - Run Fix button is protected by a checkbox confirmation to ensure backups are taken
- **Visual status** - Indicators show which fixes need attention vs which are already resolved

## Included Fixes

### 1. Fix Missing Default Workflow
**Problem**: After migrating from Joomla 3 to Joomla 4, NO articles appear in the Article Manager.

**Cause**: One or more of the four workflow tables, or Joomla's default workflow records, are missing.

**Solution**: Creates the missing tables and inserts Joomla's default workflow, stage and transitions. Workflows the site already has are left alone.

*Fix by: [Brian Teeman](https://brian.teeman.net/)*

### 2. Fix Missing Workflow Associations
**Problem**: After migrating from Joomla 3 to Joomla 4, SOME or ALL articles don't appear in the Article Manager.

**Cause**: Articles lack entries in the `#__workflow_associations` table, or their entry points to a workflow stage that no longer exists.

**Solution**: Gives those articles the default stage of the workflow set for their category.

*Fix by: [Brian Teeman](https://brian.teeman.net/)*

### 3. Fix Missing Smart Search Menu Items
**Problem**: The Smart Search (Finder) submenu items (Index, Maps, Filters, Searches) disappear from the Components menu in the administrator.

**Cause**: Menu records for these items are missing from the `#__menu` table.

**Solution**: Recreates the missing submenu items under Components > Smart Search.

*Fix by: [Tim Davis](https://cybersalt.com/)*

## Installation

1. Download the latest release ZIP from [cybersalt.com/extensions/quirky-db-fixes](https://www.cybersalt.com/extensions/quirky-db-fixes)
2. In Joomla Administrator, go to System > Install > Extensions
3. Upload and install the ZIP file
4. Access via Components > CS Quirky DB Fixes

## Permissions

Only Super Users can open the component, run fixes or download backups. Other administrators don't see it in the Components menu, and a direct link gives them a "not authorised" error.

On install, and on update for sites that never set permissions for the component, Public is denied *Configure* and *Access Administration Interface* on the component. Every user group inherits that, so only Super Users get through. Permissions that were already set are left alone.

## Usage

1. Review each fix and its diagnostic status
2. Click "Download Backup" to save a backup of affected tables
3. Check the confirmation checkbox
4. Click "Run Fix" to apply the fix
5. Review the results message

## Requirements

- Joomla 4.2+, 5.0+, or 6.0+
- PHP 8.1+
- MySQL or MariaDB

> **Why Joomla 4.2 as the floor?** The component calls `BaseDatabaseModel::getDatabase()`, which was added in Joomla 4.2. On 4.0/4.1 you would hit a fatal error when running a fix.

## License

This project is released under the GNU General Public License v2 or later.

See the [LICENSE](LICENSE) file for details.

## Credits

- **Developer**: [Cybersalt Consulting Ltd.](https://cybersalt.com)
- **Workflow fixes**: Based on solutions by [Brian Teeman](https://brian.teeman.net/)
