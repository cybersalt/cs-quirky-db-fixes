<?php

/**
 * @package     Cybersalt.Component.CsQuirkyDbFixes
 * @subpackage  Administrator
 *
 * @copyright   Copyright (C) 2026 Cybersalt Consulting Ltd. All rights reserved.
 * @license     GNU General Public License version 2 or later
 */

namespace Cybersalt\Component\CsQuirkyDbFixes\Administrator\Model;

\defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\Model\BaseDatabaseModel;
use Joomla\CMS\Workflow\Workflow;
use Joomla\Database\QueryInterface;

/**
 * Fixes Model
 *
 * @since  1.0.0
 */
class FixesModel extends BaseDatabaseModel
{
    /**
     * The extension name Joomla stores for article workflows
     *
     * @var    string
     * @since  1.2.3
     */
    protected const ARTICLE_WORKFLOW = 'com_content.article';

    /**
     * The title of Joomla's own default workflow
     *
     * @var    string
     * @since  1.2.3
     */
    protected const BASIC_WORKFLOW = 'COM_WORKFLOW_BASIC_WORKFLOW';

    /**
     * The workflow tables and the language key to show when one was created
     *
     * @var    array
     * @since  1.2.3
     */
    protected const WORKFLOW_TABLES = [
        'workflows'             => 'COM_CSQUIRKYDBFIXES_DETAIL_CREATED_WORKFLOWS_TABLE',
        'workflow_stages'       => 'COM_CSQUIRKYDBFIXES_DETAIL_CREATED_STAGES_TABLE',
        'workflow_transitions'  => 'COM_CSQUIRKYDBFIXES_DETAIL_CREATED_TRANSITIONS_TABLE',
        'workflow_associations' => 'COM_CSQUIRKYDBFIXES_DETAIL_CREATED_ASSOCIATIONS_TABLE',
    ];

    /**
     * The Smart Search submenu items, with Joomla's own titles, links and icons
     *
     * @var    array
     * @since  1.2.3
     */
    protected const SMART_SEARCH_MENU = [
        'index'    => ['title' => 'com_finder_index', 'alias' => 'smart-search-index', 'img' => 'class:finder'],
        'maps'     => ['title' => 'com_finder_maps', 'alias' => 'smart-search-maps', 'img' => 'class:finder-maps'],
        'filters'  => ['title' => 'com_finder_filters', 'alias' => 'smart-search-filters', 'img' => 'class:finder-filters'],
        'searches' => ['title' => 'com_finder_searches', 'alias' => 'smart-search-searches', 'img' => 'class:finder-searches'],
    ];

    /**
     * Get all available fixes
     *
     * @return  array  Array of fix definitions
     *
     * @since   1.0.0
     */
    public function getFixes(): array
    {
        return [
            'missing_workflow' => [
                'id'              => 'missing_workflow',
                'name'            => Text::_('COM_CSQUIRKYDBFIXES_FIX_MISSING_WORKFLOW_NAME'),
                'description'     => Text::_('COM_CSQUIRKYDBFIXES_FIX_MISSING_WORKFLOW_DESC'),
                'category'        => Text::_('COM_CSQUIRKYDBFIXES_CATEGORY_MIGRATION'),
                'author'          => 'Brian Teeman / Tim Davis',
                'author_url'      => 'https://forum.joomla.org/viewtopic.php?t=991923',
                'reference'       => 'https://www.cybersalt.com/joomla-training-cohort/no-articles-appearing-in-the-article-manager-after-migrating-to-joomla-4',
                'diagnostic_key'  => 'COM_CSQUIRKYDBFIXES_WORKFLOW_SYSTEM_MISSING',
                'sql_code'        => $this->getWorkflowSql(),
            ],
            'workflow_associations' => [
                'id'              => 'workflow_associations',
                'name'            => Text::_('COM_CSQUIRKYDBFIXES_FIX_WORKFLOW_ASSOCIATIONS_NAME'),
                'description'     => Text::_('COM_CSQUIRKYDBFIXES_FIX_WORKFLOW_ASSOCIATIONS_DESC'),
                'category'        => Text::_('COM_CSQUIRKYDBFIXES_CATEGORY_MIGRATION'),
                'author'          => 'Brian Teeman',
                'author_url'      => 'https://forum.joomla.org/viewtopic.php?t=991923',
                'reference'       => 'https://www.cybersalt.com/joomla-training-cohort/some-or-all-articles-not-appearing-in-the-article-manager-after-migrating-to-joomla-4',
                'diagnostic_key'  => 'COM_CSQUIRKYDBFIXES_ARTICLES_MISSING_ASSOCIATIONS',
                'sql_code'        => $this->getAssociationsSql(),
            ],
            'smart_search_menu' => [
                'id'              => 'smart_search_menu',
                'name'            => Text::_('COM_CSQUIRKYDBFIXES_FIX_SMART_SEARCH_MENU_NAME'),
                'description'     => Text::_('COM_CSQUIRKYDBFIXES_FIX_SMART_SEARCH_MENU_DESC'),
                'category'        => Text::_('COM_CSQUIRKYDBFIXES_CATEGORY_MAINTENANCE'),
                'author'          => 'Tim Davis',
                'author_url'      => 'https://cybersalt.com/',
                'reference'       => '',
                'diagnostic_key'  => 'COM_CSQUIRKYDBFIXES_SMART_SEARCH_MENU_MISSING',
                'sql_code'        => $this->getSmartSearchMenuSql(),
            ],
            'finder_tokens' => [
                'id'              => 'finder_tokens',
                'name'            => Text::_('COM_CSQUIRKYDBFIXES_FIX_FINDER_TOKENS_NAME'),
                'description'     => Text::_('COM_CSQUIRKYDBFIXES_FIX_FINDER_TOKENS_DESC'),
                'category'        => Text::_('COM_CSQUIRKYDBFIXES_CATEGORY_MAINTENANCE'),
                'author'          => 'Tim Davis',
                'author_url'      => 'https://cybersalt.com/',
                'reference'       => '',
                'diagnostic_key'  => 'COM_CSQUIRKYDBFIXES_FINDER_TOKENS_MISSING',
                'sql_code'        => $this->getFinderTableSql('finder_tokens') . ';',
            ],
            'finder_tokens_aggregate' => [
                'id'              => 'finder_tokens_aggregate',
                'name'            => Text::_('COM_CSQUIRKYDBFIXES_FIX_FINDER_TOKENS_AGG_NAME'),
                'description'     => Text::_('COM_CSQUIRKYDBFIXES_FIX_FINDER_TOKENS_AGG_DESC'),
                'category'        => Text::_('COM_CSQUIRKYDBFIXES_CATEGORY_MAINTENANCE'),
                'author'          => 'Tim Davis',
                'author_url'      => 'https://cybersalt.com/',
                'reference'       => '',
                'diagnostic_key'  => 'COM_CSQUIRKYDBFIXES_FINDER_TOKENS_AGG_MISSING',
                'sql_code'        => $this->getFinderTableSql('finder_tokens_aggregate') . ';',
            ],
        ];
    }

    /**
     * Run a specific fix
     *
     * @param   string  $fixId  The fix identifier
     *
     * @return  array  Result array with 'success', 'affected_rows', and 'message' keys
     *
     * @since   1.0.0
     * @throws  \Exception
     */
    public function runFix(string $fixId): array
    {
        $fixes = $this->getFixes();

        if (!isset($fixes[$fixId])) {
            return [
                'success'       => false,
                'affected_rows' => 0,
                'message'       => Text::_('COM_CSQUIRKYDBFIXES_ERROR_FIX_NOT_FOUND'),
            ];
        }

        $method = 'fix' . str_replace('_', '', ucwords($fixId, '_'));

        if (!method_exists($this, $method)) {
            return [
                'success'       => false,
                'affected_rows' => 0,
                'message'       => Text::_('COM_CSQUIRKYDBFIXES_ERROR_FIX_METHOD_NOT_FOUND'),
            ];
        }

        return $this->$method();
    }

    /**
     * Get a new query object
     *
     * Joomla 4.2 only has getQuery(true), which is deprecated in newer versions.
     *
     * @return  QueryInterface
     *
     * @since   1.2.3
     */
    protected function newQuery(): QueryInterface
    {
        $db = $this->getDatabase();

        return method_exists($db, 'createQuery') ? $db->createQuery() : $db->getQuery(true);
    }

    /**
     * Get the SQL that creates one of the workflow tables, as Joomla defines it
     *
     * @param   string  $table  The table name without prefix
     *
     * @return  string
     *
     * @since   1.2.3
     */
    protected function getWorkflowTableSql(string $table): string
    {
        // Joomla 6 added a column for the position of a stage in the workflow graph
        $position = version_compare(JVERSION, '6.0.0-dev', '>=') ? "  `position` text,\n" : '';

        $columns = [
            'workflows' => "  `id` int NOT NULL AUTO_INCREMENT,\n"
                . "  `asset_id` int DEFAULT 0,\n"
                . "  `published` tinyint NOT NULL DEFAULT 0,\n"
                . "  `title` varchar(255) NOT NULL,\n"
                . "  `description` text NOT NULL,\n"
                . "  `extension` varchar(50) NOT NULL,\n"
                . "  `default` tinyint NOT NULL DEFAULT 0,\n"
                . "  `ordering` int NOT NULL DEFAULT 0,\n"
                . "  `created` datetime NOT NULL,\n"
                . "  `created_by` int NOT NULL DEFAULT 0,\n"
                . "  `modified` datetime NOT NULL,\n"
                . "  `modified_by` int NOT NULL DEFAULT 0,\n"
                . "  `checked_out_time` datetime,\n"
                . "  `checked_out` int unsigned,\n"
                . "  PRIMARY KEY (`id`),\n"
                . "  KEY `idx_asset_id` (`asset_id`),\n"
                . "  KEY `idx_title` (`title`(191)),\n"
                . "  KEY `idx_extension` (`extension`),\n"
                . "  KEY `idx_default` (`default`),\n"
                . "  KEY `idx_created` (`created`),\n"
                . "  KEY `idx_created_by` (`created_by`),\n"
                . "  KEY `idx_modified` (`modified`),\n"
                . "  KEY `idx_modified_by` (`modified_by`),\n"
                . "  KEY `idx_checked_out` (`checked_out`)\n",
            'workflow_stages' => "  `id` int NOT NULL AUTO_INCREMENT,\n"
                . "  `asset_id` int DEFAULT 0,\n"
                . "  `ordering` int NOT NULL DEFAULT 0,\n"
                . "  `workflow_id` int NOT NULL,\n"
                . "  `published` tinyint NOT NULL DEFAULT 0,\n"
                . "  `title` varchar(255) NOT NULL,\n"
                . "  `description` text NOT NULL,\n"
                . "  `default` tinyint NOT NULL DEFAULT 0,\n"
                . $position
                . "  `checked_out_time` datetime,\n"
                . "  `checked_out` int unsigned,\n"
                . "  PRIMARY KEY (`id`),\n"
                . "  KEY `idx_workflow_id` (`workflow_id`),\n"
                . "  KEY `idx_checked_out` (`checked_out`),\n"
                . "  KEY `idx_title` (`title`(191)),\n"
                . "  KEY `idx_asset_id` (`asset_id`),\n"
                . "  KEY `idx_default` (`default`)\n",
            'workflow_transitions' => "  `id` int NOT NULL AUTO_INCREMENT,\n"
                . "  `asset_id` int DEFAULT 0,\n"
                . "  `ordering` int NOT NULL DEFAULT 0,\n"
                . "  `workflow_id` int NOT NULL,\n"
                . "  `published` tinyint NOT NULL DEFAULT 0,\n"
                . "  `title` varchar(255) NOT NULL,\n"
                . "  `description` text NOT NULL,\n"
                . "  `from_stage_id` int NOT NULL,\n"
                . "  `to_stage_id` int NOT NULL,\n"
                . "  `options` text NOT NULL,\n"
                . "  `checked_out_time` datetime,\n"
                . "  `checked_out` int unsigned,\n"
                . "  PRIMARY KEY (`id`),\n"
                . "  KEY `idx_title` (`title`(191)),\n"
                . "  KEY `idx_asset_id` (`asset_id`),\n"
                . "  KEY `idx_checked_out` (`checked_out`),\n"
                . "  KEY `idx_from_stage_id` (`from_stage_id`),\n"
                . "  KEY `idx_to_stage_id` (`to_stage_id`),\n"
                . "  KEY `idx_workflow_id` (`workflow_id`)\n",
            'workflow_associations' => "  `item_id` int NOT NULL DEFAULT 0 COMMENT 'Extension table id value',\n"
                . "  `stage_id` int NOT NULL COMMENT 'Foreign Key to #__workflow_stages.id',\n"
                . "  `extension` varchar(50) NOT NULL,\n"
                . "  PRIMARY KEY (`item_id`, `extension`),\n"
                . "  KEY `idx_item_stage_extension` (`item_id`, `stage_id`, `extension`),\n"
                . "  KEY `idx_item_id` (`item_id`),\n"
                . "  KEY `idx_stage_id` (`stage_id`),\n"
                . "  KEY `idx_extension` (`extension`)\n",
        ];

        return "CREATE TABLE IF NOT EXISTS `#__" . $table . "` (\n" . $columns[$table]
            . ") ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 DEFAULT COLLATE=utf8mb4_unicode_ci";
    }

    /**
     * Get the SQL that inserts Joomla's own default workflow
     *
     * @param   bool  $useDefaultId  True for Joomla's own id, false for the next free one
     *
     * @return  string
     *
     * @since   1.2.3
     */
    protected function getInsertWorkflowSql(bool $useDefaultId): string
    {
        return "INSERT INTO `#__workflows`\n"
            . "  (`id`, `asset_id`, `published`, `title`, `description`, `extension`, `default`,\n"
            . "   `ordering`, `created`, `created_by`, `modified`, `modified_by`)\n"
            . "VALUES\n"
            . "  (" . ($useDefaultId ? '1' : 'NULL') . ", 0, 1, '" . self::BASIC_WORKFLOW . "', '', '" . self::ARTICLE_WORKFLOW . "', 1,\n"
            . "   1, CURRENT_TIMESTAMP(), 0, CURRENT_TIMESTAMP(), 0)";
    }

    /**
     * Get the SQL that inserts Joomla's own default stage
     *
     * @param   bool  $useDefaultId  True for Joomla's own id, false for the next free one
     * @param   int   $workflowId    The workflow the stage belongs to
     *
     * @return  string
     *
     * @since   1.2.3
     */
    protected function getInsertStageSql(bool $useDefaultId, int $workflowId): string
    {
        return "INSERT INTO `#__workflow_stages`\n"
            . "  (`id`, `asset_id`, `ordering`, `workflow_id`, `published`, `title`, `description`, `default`)\n"
            . "VALUES\n"
            . "  (" . ($useDefaultId ? '1' : 'NULL') . ", 0, 1, " . $workflowId . ", 1, 'COM_WORKFLOW_BASIC_STAGE', '', 1)";
    }

    /**
     * Get the SQL that inserts Joomla's own 7 default transitions
     *
     * @param   bool  $useDefaultIds  True for Joomla's own ids, false for the next free ones
     * @param   int   $workflowId     The workflow the transitions belong to
     * @param   int   $stageId        The default stage of that workflow
     *
     * @return  string
     *
     * @since   1.2.3
     */
    protected function getInsertTransitionsSql(bool $useDefaultIds, int $workflowId, int $stageId): string
    {
        $transitions = [
            1 => ['UNPUBLISH', '{"publishing":"0"}'],
            2 => ['PUBLISH', '{"publishing":"1"}'],
            3 => ['TRASH', '{"publishing":"-2"}'],
            4 => ['ARCHIVE', '{"publishing":"2"}'],
            5 => ['FEATURE', '{"featuring":"1"}'],
            6 => ['UNFEATURE', '{"featuring":"0"}'],
            7 => ['PUBLISH_AND_FEATURE', '{"publishing":"1","featuring":"1"}'],
        ];

        $rows = [];

        foreach ($transitions as $number => [$title, $options]) {
            $rows[] = "  (" . ($useDefaultIds ? $number : 'NULL') . ", 0, 1, " . $number . ", " . $workflowId
                . ", '" . $title . "', '', -1, " . $stageId . ", '" . $options . "')";
        }

        return "INSERT INTO `#__workflow_transitions`\n"
            . "  (`id`, `asset_id`, `published`, `ordering`, `workflow_id`, `title`, `description`,\n"
            . "   `from_stage_id`, `to_stage_id`, `options`)\n"
            . "VALUES\n"
            . implode(",\n", $rows);
    }

    /**
     * Get the SQL shown for the workflow fix
     *
     * @return  string
     *
     * @since   1.2.3
     */
    protected function getWorkflowSql(): string
    {
        $sql = "-- 1. Create the workflow tables that are missing:\n\n";

        foreach (array_keys(self::WORKFLOW_TABLES) as $table) {
            $sql .= $this->getWorkflowTableSql($table) . ";\n\n";
        }

        return $sql
            . "-- 2. Only if the site has no article workflow at all\n"
            . "--    (here and below, the next free id is used if Joomla's own is taken):\n\n"
            . $this->getInsertWorkflowSql(true) . ";\n\n"
            . "-- 3. Only if the default workflow has no stages:\n\n"
            . $this->getInsertStageSql(true, 1) . ";\n\n"
            . "-- 4. Only if the default workflow is Joomla's own Basic Workflow\n"
            . "--    and it has no transitions:\n\n"
            . $this->getInsertTransitionsSql(true, 1, 1) . ";";
    }

    /**
     * Get the SQL statements that give articles a workflow stage
     *
     * @param   string  $stageId      The stage id
     * @param   string  $categoryIds  Comma separated ids of the categories that use this stage
     *
     * @return  string[]
     *
     * @since   1.2.3
     */
    protected function getAssociationStatements(string $stageId, string $categoryIds): array
    {
        return [
            "UPDATE `#__workflow_associations` AS wa\n"
                . "INNER JOIN `#__content` AS c ON c.`id` = wa.`item_id`\n"
                . "LEFT JOIN `#__workflow_stages` AS ws ON ws.`id` = wa.`stage_id`\n"
                . "LEFT JOIN `#__workflows` AS w ON w.`id` = ws.`workflow_id`\n"
                . "SET wa.`stage_id` = " . $stageId . "\n"
                . "WHERE wa.`extension` = '" . self::ARTICLE_WORKFLOW . "'\n"
                . "  AND w.`id` IS NULL\n"
                . "  AND c.`catid` IN (" . $categoryIds . ")",
            "INSERT INTO `#__workflow_associations` (`item_id`, `stage_id`, `extension`)\n"
                . "SELECT c.`id`, " . $stageId . ", '" . self::ARTICLE_WORKFLOW . "'\n"
                . "FROM `#__content` AS c\n"
                . "WHERE c.`catid` IN (" . $categoryIds . ")\n"
                . "  AND NOT EXISTS (\n"
                . "    SELECT wa.`item_id`\n"
                . "    FROM `#__workflow_associations` AS wa\n"
                . "    WHERE wa.`item_id` = c.`id`\n"
                . "      AND wa.`extension` = '" . self::ARTICLE_WORKFLOW . "'\n"
                . "  )",
        ];
    }

    /**
     * Get the SQL shown for the workflow associations fix
     *
     * @return  string
     *
     * @since   1.2.3
     */
    protected function getAssociationsSql(): string
    {
        [$update, $insert] = $this->getAssociationStatements('{stage id}', '{category ids}');

        return "-- Joomla looks up the default stage of the workflow set for each category.\n"
            . "-- Both statements run once per stage, for the categories that use it.\n\n"
            . "-- 1. Articles whose workflow stage no longer exists:\n\n"
            . $update . ";\n\n"
            . "-- 2. Articles without a workflow association:\n\n"
            . $insert . ";";
    }

    /**
     * Get the SQL shown for the Smart Search menu fix
     *
     * @return  string
     *
     * @since   1.2.3
     */
    protected function getSmartSearchMenuSql(): string
    {
        $sql = "-- Runs through Joomla's own menu table class, once per missing item.\n"
            . "-- The class fills in {lft}, {rgt} and the path of the new item, and leaves\n"
            . "-- the path of every other menu item alone.\n\n"
            . "-- Make room at the end of Components > Smart Search:\n\n"
            . "UPDATE `#__menu` SET `lft` = `lft` + 2 WHERE `lft` > {parent rgt};\n"
            . "UPDATE `#__menu` SET `rgt` = `rgt` + 2 WHERE `rgt` >= {parent rgt};\n\n"
            . "-- Add the item (columns that stay empty are left out here):";

        foreach (self::SMART_SEARCH_MENU as $view => $item) {
            $sql .= "\n\nINSERT INTO `#__menu`\n"
                . "  (`menutype`, `title`, `alias`, `link`, `type`, `published`, `parent_id`, `level`,\n"
                . "   `component_id`, `access`, `img`, `params`, `language`, `client_id`, `lft`, `rgt`)\n"
                . "VALUES\n"
                . "  ('main', '" . $item['title'] . "', '" . $item['alias'] . "', 'index.php?option=com_finder&view=" . $view . "',\n"
                . "   'component', 1, {parent id}, {parent level} + 1,\n"
                . "   {com_finder id}, 0, '" . $item['img'] . "', '{}', '*', 1, {lft}, {rgt});";
        }

        return $sql;
    }

    /**
     * Get the SQL that creates one of the Smart Search MEMORY tables, as Joomla defines it
     *
     * @param   string  $table  The table name without prefix
     *
     * @return  string
     *
     * @since   1.2.3
     */
    protected function getFinderTableSql(string $table): string
    {
        $collations = $this->getFinderCollations();
        $term       = "varchar(75) CHARACTER SET utf8mb4 COLLATE " . $collations['term'] . " NOT NULL";

        $columns = [
            'finder_tokens' => "  `term` " . $term . ",\n"
                . "  `stem` " . $term . " DEFAULT '',\n"
                . "  `common` tinyint unsigned NOT NULL DEFAULT 0,\n"
                . "  `phrase` tinyint unsigned NOT NULL DEFAULT 0,\n"
                . "  `weight` float unsigned NOT NULL DEFAULT 1,\n"
                . "  `context` tinyint unsigned NOT NULL DEFAULT 2,\n"
                . "  `language` char(7) NOT NULL DEFAULT '',\n"
                . "  KEY `idx_word` (`term`),\n"
                . "  KEY `idx_stem` (`stem`),\n"
                . "  KEY `idx_context` (`context`),\n"
                . "  KEY `idx_language` (`language`)\n",
            'finder_tokens_aggregate' => "  `term_id` int unsigned NOT NULL,\n"
                . "  `term` " . $term . ",\n"
                . "  `stem` " . $term . " DEFAULT '',\n"
                . "  `common` tinyint unsigned NOT NULL DEFAULT 0,\n"
                . "  `phrase` tinyint unsigned NOT NULL DEFAULT 0,\n"
                . "  `term_weight` float unsigned NOT NULL DEFAULT 0,\n"
                . "  `context` tinyint unsigned NOT NULL DEFAULT 2,\n"
                . "  `context_weight` float unsigned NOT NULL DEFAULT 0,\n"
                . "  `total_weight` float unsigned NOT NULL DEFAULT 0,\n"
                . "  `language` char(7) NOT NULL DEFAULT '',\n"
                . "  KEY `token` (`term`),\n"
                . "  KEY `keyword_id` (`term_id`)\n",
        ];

        return "CREATE TABLE IF NOT EXISTS `#__" . $table . "` (\n" . $columns[$table]
            . ") ENGINE=MEMORY DEFAULT CHARSET=utf8mb4 DEFAULT COLLATE=" . $collations['table'];
    }

    /**
     * Restore the workflow system for articles
     *
     * After migrating from Joomla 3 to Joomla 4/5, the workflow tables or their
     * default records may be missing. This creates the missing tables, and inserts
     * Joomla's own default workflow, stage and transitions only where the site has
     * nothing in their place. Existing workflows are never changed.
     *
     * @return  array  Result array
     *
     * @since   1.0.0
     */
    protected function fixMissingWorkflow(): array
    {
        $db      = $this->getDatabase();
        $actions = 0;
        $details = [];
        $created = [];

        try {
            // Step 1: Create the missing tables. MySQL can't roll these back, so they come first.
            foreach (self::WORKFLOW_TABLES as $table => $detail) {
                if ($this->isTableMissing($table)) {
                    $db->setQuery($this->getWorkflowTableSql($table))->execute();
                    $actions++;
                    $details[] = Text::_($detail);
                }
            }

            $created = $details;

            $db->transactionStart();

            try {
                $workflow = $this->getDefaultWorkflow();
                $inserted = false;

                // Step 2: Insert the default workflow, but never next to workflows the site already has
                if (!$workflow) {
                    if ($this->countRows('workflows', "`extension` = '" . self::ARTICLE_WORKFLOW . "'") > 0) {
                        throw new \RuntimeException(Text::_('COM_CSQUIRKYDBFIXES_ERROR_WORKFLOW_NEEDS_DEFAULT'));
                    }

                    $useDefaultId = $this->countRows('workflows', '`id` = 1') === 0;
                    $db->setQuery($this->getInsertWorkflowSql($useDefaultId))->execute();
                    $inserted = true;
                    $workflow = $this->getDefaultWorkflow();
                    $actions++;
                    $details[] = Text::_('COM_CSQUIRKYDBFIXES_DETAIL_INSERTED_WORKFLOW');
                }

                // Step 3: Insert the default stage if the default workflow has no stages
                if (!$workflow->stage_id) {
                    if (!$inserted && $this->countRows('workflow_stages', '`workflow_id` = ' . (int) $workflow->id) > 0) {
                        throw new \RuntimeException(Text::_('COM_CSQUIRKYDBFIXES_ERROR_WORKFLOW_NEEDS_DEFAULT'));
                    }

                    $useDefaultId = $this->countRows('workflow_stages', '`id` = 1') === 0;
                    $db->setQuery($this->getInsertStageSql($useDefaultId, (int) $workflow->id))->execute();
                    $workflow = $this->getDefaultWorkflow();
                    $actions++;
                    $details[] = Text::_('COM_CSQUIRKYDBFIXES_DETAIL_INSERTED_STAGE');
                }

                // Step 4: Insert the default transitions if Joomla's own workflow has none
                if ($this->lacksBasicTransitions($workflow, $inserted)) {
                    $useDefaultIds = $this->countRows('workflow_transitions', '`id` BETWEEN 1 AND 7') === 0;
                    $db->setQuery($this->getInsertTransitionsSql($useDefaultIds, (int) $workflow->id, (int) $workflow->stage_id))->execute();
                    $count = (int) $db->getAffectedRows();
                    $actions += $count;
                    $details[] = Text::sprintf('COM_CSQUIRKYDBFIXES_DETAIL_INSERTED_TRANSITIONS', $count);
                }

                $db->transactionCommit();
            } catch (\Exception $e) {
                $db->transactionRollback();

                throw $e;
            }

            return [
                'success'       => true,
                'affected_rows' => $actions,
                'message'       => $actions > 0
                    ? Text::sprintf('COM_CSQUIRKYDBFIXES_FIX_MISSING_WORKFLOW_RESULT', $actions) . ' (' . implode('; ', $details) . ')'
                    : Text::_('COM_CSQUIRKYDBFIXES_NO_ISSUES_FOUND'),
            ];
        } catch (\Exception $e) {
            return [
                'success'       => false,
                'affected_rows' => 0,
                'message'       => ($created ? implode('; ', $created) . '. ' : '') . $e->getMessage(),
            ];
        }
    }

    /**
     * Give articles without a valid workflow stage the default stage for their category
     *
     * After migrating from Joomla 3 to Joomla 4/5, some or all articles don't appear
     * in the Article Manager because they lack entries in the #__workflow_associations
     * table, or because the stage in their entry no longer exists.
     *
     * @return  array  Result array
     *
     * @since   1.0.0
     */
    protected function fixWorkflowAssociations(): array
    {
        $db = $this->getDatabase();

        try {
            if ($this->isWorkflowTableMissing()) {
                throw new \RuntimeException(Text::_('COM_CSQUIRKYDBFIXES_ERROR_RUN_WORKFLOW_FIX_FIRST'));
            }

            // Let Joomla decide on the stage for each category before anything is written
            $query = $this->getHiddenArticlesQuery()
                ->select('DISTINCT ' . $db->quoteName('c.catid'));

            $workflow = new Workflow(self::ARTICLE_WORKFLOW, Factory::getApplication(), $db);
            $stages   = [];

            foreach ($db->setQuery($query)->loadColumn() ?: [] as $categoryId) {
                $stageId = (int) $workflow->getDefaultStageByCategory((int) $categoryId);

                if (!$stageId) {
                    throw new \RuntimeException(Text::_('COM_CSQUIRKYDBFIXES_ERROR_RUN_WORKFLOW_FIX_FIRST'));
                }

                $stages[$stageId][] = (int) $categoryId;
            }

            $affectedRows = 0;

            $db->transactionStart();

            try {
                foreach ($stages as $stageId => $categoryIds) {
                    foreach ($this->getAssociationStatements((string) $stageId, implode(', ', $categoryIds)) as $sql) {
                        $db->setQuery($sql)->execute();
                        $affectedRows += (int) $db->getAffectedRows();
                    }
                }

                $db->transactionCommit();
            } catch (\Exception $e) {
                $db->transactionRollback();

                throw $e;
            }

            return [
                'success'       => true,
                'affected_rows' => $affectedRows,
                'message'       => $affectedRows > 0
                    ? Text::sprintf('COM_CSQUIRKYDBFIXES_FIX_WORKFLOW_ASSOCIATIONS_RESULT', $affectedRows)
                    : Text::_('COM_CSQUIRKYDBFIXES_NO_ISSUES_FOUND'),
            ];
        } catch (\Exception $e) {
            return [
                'success'       => false,
                'affected_rows' => 0,
                'message'       => $e->getMessage(),
            ];
        }
    }

    /**
     * Fix missing Smart Search submenu items in administrator menu
     *
     * Sometimes the Smart Search submenu items (Index, Maps, Filters, Searches)
     * go missing from the Components menu. This fix recreates them with Joomla's
     * own menu table class, which keeps the menu tree valid.
     *
     * @return  array  Result array
     *
     * @since   1.0.0
     */
    protected function fixSmartSearchMenu(): array
    {
        $db            = $this->getDatabase();
        $insertedCount = 0;

        try {
            // Get the parent Smart Search menu item
            $query = $this->newQuery()
                ->select($db->quoteName('id'))
                ->from($db->quoteName('#__menu'))
                ->where($db->quoteName('menutype') . ' = ' . $db->quote('main'))
                ->where($db->quoteName('link') . ' = ' . $db->quote('index.php?option=com_finder'))
                ->where($db->quoteName('client_id') . ' = 1');
            $parentId = (int) $db->setQuery($query)->loadResult();

            if (!$parentId) {
                throw new \RuntimeException(Text::_('COM_CSQUIRKYDBFIXES_ERROR_SMART_SEARCH_PARENT_NOT_FOUND'));
            }

            // Get the component_id for com_finder
            $query = $this->newQuery()
                ->select($db->quoteName('extension_id'))
                ->from($db->quoteName('#__extensions'))
                ->where($db->quoteName('element') . ' = ' . $db->quote('com_finder'))
                ->where($db->quoteName('type') . ' = ' . $db->quote('component'));
            $componentId = (int) $db->setQuery($query)->loadResult();

            if (!$componentId) {
                throw new \RuntimeException(Text::_('COM_CSQUIRKYDBFIXES_ERROR_FINDER_COMPONENT_NOT_FOUND'));
            }

            $factory = Factory::getApplication()->bootComponent('com_menus')->getMVCFactory();

            foreach ($this->getMissingSmartSearchViews() as $view) {
                $item  = self::SMART_SEARCH_MENU[$view];
                $table = $factory->createTable('Menu', 'Administrator');

                $data = [
                    'menutype'          => 'main',
                    'title'             => $item['title'],
                    'alias'             => $item['alias'],
                    'note'              => '',
                    'path'              => '',
                    'link'              => 'index.php?option=com_finder&view=' . $view,
                    'type'              => 'component',
                    'published'         => 1,
                    'parent_id'         => $parentId,
                    'component_id'      => $componentId,
                    'browserNav'        => 0,
                    'access'            => 0,
                    'img'               => $item['img'],
                    'template_style_id' => 0,
                    'params'            => '{}',
                    'home'              => 0,
                    'language'          => '*',
                    'client_id'         => 1,
                ];

                $table->setLocation($parentId, 'last-child');

                if (!$table->bind($data) || !$table->check() || !$table->store()) {
                    throw new \RuntimeException($item['title'] . ': ' . strip_tags((string) $table->getError()));
                }

                $insertedCount++;
            }

            return [
                'success'       => true,
                'affected_rows' => $insertedCount,
                'message'       => $insertedCount > 0
                    ? Text::sprintf('COM_CSQUIRKYDBFIXES_FIX_SMART_SEARCH_MENU_RESULT', $insertedCount)
                    : Text::_('COM_CSQUIRKYDBFIXES_SMART_SEARCH_MENU_ALREADY_EXISTS'),
            ];
        } catch (\Exception $e) {
            return [
                'success'       => false,
                'affected_rows' => $insertedCount,
                'message'       => $e->getMessage(),
            ];
        }
    }

    /**
     * Fix missing finder_tokens MEMORY table
     *
     * @return  array  Result array
     *
     * @since   1.0.0
     */
    protected function fixFinderTokens(): array
    {
        return $this->createFinderTable('finder_tokens', 'COM_CSQUIRKYDBFIXES_FIX_FINDER_TOKENS_RESULT');
    }

    /**
     * Fix missing finder_tokens_aggregate MEMORY table
     *
     * @return  array  Result array
     *
     * @since   1.0.0
     */
    protected function fixFinderTokensAggregate(): array
    {
        return $this->createFinderTable('finder_tokens_aggregate', 'COM_CSQUIRKYDBFIXES_FIX_FINDER_TOKENS_AGG_RESULT');
    }

    /**
     * Create one of the Smart Search MEMORY tables if it is missing
     *
     * @param   string  $table      The table name without prefix
     * @param   string  $resultKey  The language key to show when the table was created
     *
     * @return  array  Result array
     *
     * @since   1.2.3
     */
    protected function createFinderTable(string $table, string $resultKey): array
    {
        try {
            $missing = $this->isTableMissing($table);

            if ($missing) {
                $this->getDatabase()->setQuery($this->getFinderTableSql($table))->execute();
            }

            return [
                'success'       => true,
                'affected_rows' => $missing ? 1 : 0,
                'message'       => Text::_($missing ? $resultKey : 'COM_CSQUIRKYDBFIXES_NO_ISSUES_FOUND'),
            ];
        } catch (\Exception $e) {
            return [
                'success'       => false,
                'affected_rows' => 0,
                'message'       => $e->getMessage(),
            ];
        }
    }

    /**
     * Get the collations used by the existing `#__finder_terms` table
     *
     * The MEMORY tables get JOINed with `#__finder_terms` on `term` and
     * `language`, so they have to use the same collations. On a normal site
     * these are Joomla's own: utf8mb4_bin for `term` and `stem`, and
     * utf8mb4_unicode_ci for the table. Using the database-level collation
     * (@@collation_database) is unreliable because shared hosting often
     * defaults to latin1_swedish_ci even when Joomla tables use utf8mb4.
     *
     * @return  array  Collations with 'term' and 'table' keys
     *
     * @since   1.0.0
     */
    protected function getFinderCollations(): array
    {
        $db = $this->getDatabase();
        $prefix = $db->getPrefix();

        // Joomla's own collations
        $collations = ['term' => 'utf8mb4_bin', 'table' => 'utf8mb4_unicode_ci'];

        try {
            $sql = "SELECT COLUMN_NAME AS " . $db->quoteName('name') . ", COLLATION_NAME AS " . $db->quoteName('collation')
                . " FROM information_schema.COLUMNS"
                . " WHERE TABLE_SCHEMA = DATABASE()"
                . " AND TABLE_NAME = " . $db->quote($prefix . 'finder_terms')
                . " AND COLUMN_NAME IN ('term', 'language')";

            $db->setQuery($sql);
            $found = $db->loadAssocList('name', 'collation');

            foreach (['term' => 'term', 'table' => 'language'] as $key => $column) {
                if (preg_match('/^utf8mb4_\w+$/D', (string) ($found[$column] ?? ''))) {
                    $collations[$key] = $found[$column];
                }
            }
        } catch (\Exception $e) {
            // Keep the defaults
        }

        return $collations;
    }

    /**
     * Check if a database table is missing
     *
     * @param   string  $tableName  The table name without prefix (e.g., 'workflow_stages')
     *
     * @return  bool  True if the table is missing
     *
     * @since   1.0.0
     */
    protected function isTableMissing(string $tableName): bool
    {
        $db = $this->getDatabase();

        // The underscore is a wildcard in LIKE, so escape it to match this one table only
        $pattern = $db->escape($db->getPrefix() . $tableName, true);

        return empty($db->setQuery('SHOW TABLES LIKE ' . $db->quote($pattern, false))->loadResult());
    }

    /**
     * Check if one of the 4 workflow tables is missing
     *
     * @return  bool  True if at least one table is missing
     *
     * @since   1.2.3
     */
    protected function isWorkflowTableMissing(): bool
    {
        foreach (array_keys(self::WORKFLOW_TABLES) as $table) {
            if ($this->isTableMissing($table)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Count the rows in a table
     *
     * @param   string  $table  The table name without prefix
     * @param   string  $where  The condition
     *
     * @return  int
     *
     * @since   1.2.3
     */
    protected function countRows(string $table, string $where): int
    {
        return (int) $this->getDatabase()
            ->setQuery('SELECT COUNT(*) FROM `#__' . $table . '` WHERE ' . $where)
            ->loadResult();
    }

    /**
     * Get the published default workflow for articles
     *
     * @return  object|null  Object with id, title and stage_id (the published default
     *                       stage, or null if there is none), or null without a workflow
     *
     * @since   1.2.3
     */
    protected function getDefaultWorkflow(): ?object
    {
        return $this->getDatabase()->setQuery(
            "SELECT w.`id`, w.`title`, ws.`id` AS `stage_id`"
            . " FROM `#__workflows` AS w"
            . " LEFT JOIN `#__workflow_stages` AS ws"
            . " ON ws.`workflow_id` = w.`id` AND ws.`default` = 1 AND ws.`published` = 1"
            . " WHERE w.`extension` = '" . self::ARTICLE_WORKFLOW . "' AND w.`default` = 1 AND w.`published` = 1"
            . " ORDER BY ws.`id` IS NULL, w.`id`, ws.`id` LIMIT 1"
        )->loadObject() ?: null;
    }

    /**
     * Check if the default workflow is Joomla's own and lost its transitions
     *
     * A workflow with some transitions left is someone's choice, so it doesn't count.
     *
     * @param   object  $workflow  The default workflow
     * @param   bool    $inserted  True if this fix just inserted the workflow
     *
     * @return  bool
     *
     * @since   1.2.3
     */
    protected function lacksBasicTransitions(object $workflow, bool $inserted = false): bool
    {
        return ($inserted || (int) $workflow->id === 1)
            && $workflow->title === self::BASIC_WORKFLOW
            && $this->countRows('workflow_transitions', '`workflow_id` = ' . (int) $workflow->id) === 0;
    }

    /**
     * Get a query for the articles Joomla leaves out of the Article Manager
     *
     * The Article Manager only shows articles with a workflow association that leads
     * to an existing stage in an existing workflow.
     *
     * @return  QueryInterface  Query without a select clause
     *
     * @since   1.2.3
     */
    protected function getHiddenArticlesQuery(): QueryInterface
    {
        $db = $this->getDatabase();

        return $this->newQuery()
            ->from($db->quoteName('#__content', 'c'))
            ->join(
                'LEFT',
                $db->quoteName('#__workflow_associations', 'wa'),
                $db->quoteName('wa.item_id') . ' = ' . $db->quoteName('c.id')
                . ' AND ' . $db->quoteName('wa.extension') . ' = ' . $db->quote(self::ARTICLE_WORKFLOW)
            )
            ->join('LEFT', $db->quoteName('#__workflow_stages', 'ws'), $db->quoteName('ws.id') . ' = ' . $db->quoteName('wa.stage_id'))
            ->join('LEFT', $db->quoteName('#__workflows', 'w'), $db->quoteName('w.id') . ' = ' . $db->quoteName('ws.workflow_id'))
            ->where($db->quoteName('w.id') . ' IS NULL');
    }

    /**
     * Check if the workflow system is incomplete
     *
     * Returns true if a workflow table is missing, if there is no published default
     * article workflow with a published default stage, or if Joomla's own default
     * workflow has no transitions. Other workflows a site uses are fine as they are.
     *
     * @return  bool  True if any part of the workflow system is missing
     *
     * @since   1.0.0
     */
    public function isDefaultWorkflowMissing(): bool
    {
        if ($this->isWorkflowTableMissing()) {
            return true;
        }

        $workflow = $this->getDefaultWorkflow();

        return !$workflow || !$workflow->stage_id || $this->lacksBasicTransitions($workflow);
    }

    /**
     * Get count of articles with a missing or broken workflow association
     *
     * @return  int  Number of articles that don't appear in the Article Manager
     *
     * @since   1.0.0
     */
    public function getMissingWorkflowAssociationsCount(): int
    {
        $query = $this->getHiddenArticlesQuery()->select('COUNT(*)');

        return (int) $this->getDatabase()->setQuery($query)->loadResult();
    }

    /**
     * Get the Smart Search views without a submenu item
     *
     * @return  string[]
     *
     * @since   1.2.3
     */
    protected function getMissingSmartSearchViews(): array
    {
        $db      = $this->getDatabase();
        $missing = [];

        foreach (array_keys(self::SMART_SEARCH_MENU) as $view) {
            $query = $this->newQuery()
                ->select('COUNT(*)')
                ->from($db->quoteName('#__menu'))
                ->where($db->quoteName('menutype') . ' = ' . $db->quote('main'))
                ->where($db->quoteName('link') . ' LIKE ' . $db->quote('%com_finder&view=' . $view . '%'))
                ->where($db->quoteName('client_id') . ' = 1');

            if ((int) $db->setQuery($query)->loadResult() === 0) {
                $missing[] = $view;
            }
        }

        return $missing;
    }

    /**
     * Get count of missing Smart Search submenu items
     *
     * @return  int  Number of missing submenu items (0-4)
     *
     * @since   1.0.0
     */
    public function getMissingSmartSearchMenuCount(): int
    {
        return \count($this->getMissingSmartSearchViews());
    }

    /**
     * Check if the finder_tokens MEMORY table exists
     *
     * @return  bool  True if the table is missing
     *
     * @since   1.0.0
     */
    public function isFinderTokensMissing(): bool
    {
        return $this->isTableMissing('finder_tokens');
    }

    /**
     * Check if the finder_tokens_aggregate MEMORY table exists
     *
     * @return  bool  True if the table is missing
     *
     * @since   1.0.0
     */
    public function isFinderTokensAggregateMissing(): bool
    {
        return $this->isTableMissing('finder_tokens_aggregate');
    }

    /**
     * Get a SQL backup of tables affected by a specific fix
     *
     * @param   string  $fixId  The fix identifier
     *
     * @return  array  Result array with 'success', 'filename', 'content', and 'message' keys
     *
     * @since   1.0.0
     */
    public function getBackup(string $fixId): array
    {
        // Map fix IDs to their affected tables
        $tableMap = [
            'missing_workflow'         => ['#__workflows', '#__workflow_stages', '#__workflow_transitions', '#__workflow_associations'],
            'workflow_associations'     => ['#__workflow_associations'],
            'smart_search_menu'        => ['#__menu'],
            'finder_tokens'            => ['#__finder_tokens'],
            'finder_tokens_aggregate'  => ['#__finder_tokens_aggregate'],
        ];

        if (!isset($tableMap[$fixId])) {
            return [
                'success' => false,
                'message' => Text::_('COM_CSQUIRKYDBFIXES_ERROR_FIX_NOT_FOUND'),
            ];
        }

        $db = $this->getDatabase();
        $tables = $tableMap[$fixId];
        $output = [];

        // Build real table names with prefix for filename
        $realTableNames = [];
        foreach ($tables as $table) {
            $realTableNames[] = str_replace('#__', $db->getPrefix(), $table);
        }

        // Add header
        $output[] = "-- CS Quirky DB Fixes - Backup";
        $output[] = "-- Fix: " . $fixId;
        $output[] = "-- Date: " . Factory::getDate()->format('Y-m-d H:i:s');
        $output[] = "-- Tables: " . implode(', ', $realTableNames);
        $output[] = "";
        $output[] = "SET NAMES utf8mb4;";
        $output[] = "SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO';";
        $output[] = "SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0;";
        $output[] = "";

        try {
            foreach ($tables as $table) {
                $realTable = str_replace('#__', $db->getPrefix(), $table);

                if ($this->isTableMissing(substr($table, 3))) {
                    $output[] = "-- Table `" . $realTable . "` did not exist when this backup was made";
                    $output[] = "";

                    continue;
                }

                // Read everything first, so a table that can't be read never ends up as a DROP without its data
                $createTable = $db->setQuery("SHOW CREATE TABLE " . $db->quoteName($realTable))->loadRow();
                $rows        = $db->setQuery($this->newQuery()->select('*')->from($db->quoteName($realTable)))->loadAssocList();

                if (empty($createTable[1]) || !\is_array($rows)) {
                    throw new \RuntimeException($realTable);
                }

                $output[] = "-- --------------------------------------------------------";
                $output[] = "-- Table structure for table `" . $realTable . "`";
                $output[] = "-- --------------------------------------------------------";
                $output[] = "";
                $output[] = "DROP TABLE IF EXISTS `" . $realTable . "`;";
                $output[] = $createTable[1] . ";";
                $output[] = "";
                $output[] = "-- --------------------------------------------------------";
                $output[] = "-- Data for table `" . $realTable . "`";
                $output[] = "-- --------------------------------------------------------";
                $output[] = "";

                foreach ($rows as $row) {
                    $values = array_map(
                        static fn ($value) => $value === null ? 'NULL' : $db->quote($value),
                        array_values($row)
                    );

                    $output[] = "INSERT INTO `" . $realTable . "` (`" . implode('`, `', array_keys($row)) . "`) VALUES (" . implode(', ', $values) . ");";
                }

                $output[] = "";
            }
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => Text::sprintf('COM_CSQUIRKYDBFIXES_ERROR_BACKUP_FAILED', $e->getMessage()),
            ];
        }

        $output[] = "SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS;";
        $output[] = "SET SQL_MODE=@OLD_SQL_MODE;";
        $output[] = "";
        $output[] = "-- End of backup";

        // Generate filename - use "table" for single, "tables" for multiple
        if (count($realTableNames) === 1) {
            $tableNamePart = $realTableNames[0] . '_table';
        } else {
            // Use a short descriptive name for multiple tables
            $tableNamePart = $db->getPrefix() . 'workflow_tables';
        }
        $filename = 'backup_of_' . $tableNamePart . '_' . Factory::getDate()->format('Y-m-d_His') . '.sql';

        return [
            'success'  => true,
            'filename' => $filename,
            'content'  => implode("\n", $output),
            'message'  => '',
        ];
    }

    /**
     * Get diagnostics for all fixes
     *
     * Each check runs on its own, so one that can't run never takes the page down.
     *
     * @return  array  Array of fix IDs to diagnostic info with 'is_missing', 'missing_count'
     *                 and 'message' (null to use the fix's own text) keys
     *
     * @since   1.0.0
     */
    public function getDiagnostics(): array
    {
        $checks = [
            'missing_workflow'        => fn () => $this->isDefaultWorkflowMissing(),
            'workflow_associations'   => fn () => $this->isWorkflowTableMissing()
                ? Text::_('COM_CSQUIRKYDBFIXES_ERROR_RUN_WORKFLOW_FIX_FIRST')
                : $this->getMissingWorkflowAssociationsCount(),
            'smart_search_menu'       => fn () => $this->getMissingSmartSearchMenuCount(),
            'finder_tokens'           => fn () => $this->isFinderTokensMissing(),
            'finder_tokens_aggregate' => fn () => $this->isFinderTokensAggregateMissing(),
        ];

        $diagnostics = [];

        foreach ($checks as $fixId => $check) {
            try {
                $result = $check();
            } catch (\Exception $e) {
                $result = Text::sprintf('COM_CSQUIRKYDBFIXES_DIAGNOSTIC_FAILED', $e->getMessage());
            }

            $diagnostics[$fixId] = [
                'is_missing'    => $result === true || \is_string($result),
                'missing_count' => \is_int($result) ? $result : null,
                'message'       => \is_string($result) ? $result : null,
            ];
        }

        return $diagnostics;
    }
}
