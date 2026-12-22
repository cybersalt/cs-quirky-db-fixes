<?php

/**
 * @package     Cybersalt.Component.CsQuirkyDbFixes
 * @subpackage  Administrator
 *
 * @copyright   Copyright (C) 2026 Cybersalt Consulting Ltd. All rights reserved.
 * @license     GNU General Public License version 2 or later
 */

namespace Cybersalt\Component\CsQuirkyDbFixes\Administrator\Controller;

\defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\Controller\BaseController;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Session\Session;

/**
 * Fixes Controller
 *
 * @since  1.0.0
 */
class FixesController extends BaseController
{
    /**
     * Execute a database fix
     *
     * @return  void
     *
     * @since   1.0.0
     */
    public function runfix()
    {
        // Check for request forgeries
        Session::checkToken() or die(Text::_('JINVALID_TOKEN'));

        $app = Factory::getApplication();

        // Check for Super User access
        if (!$app->getIdentity()->authorise('core.admin')) {
            $app->enqueueMessage(Text::_('JERROR_ALERTNOAUTHOR'), 'error');
            $this->setRedirect(Route::_('index.php', false));

            return;
        }

        $fixId = $this->input->getCmd('fix_id', '');

        if (empty($fixId)) {
            $app->enqueueMessage(Text::_('COM_CSQUIRKYDBFIXES_ERROR_NO_FIX_SELECTED'), 'error');
            $this->setRedirect(Route::_('index.php?option=com_csquirkydbfixes&view=fixes', false));
            return;
        }

        /** @var \Cybersalt\Component\CsQuirkyDbFixes\Administrator\Model\FixesModel $model */
        $model = $this->getModel('Fixes');

        try {
            $result = $model->runFix($fixId);

            // Messages are printed as HTML and can hold database errors
            $message = htmlspecialchars($result['message'], ENT_QUOTES, 'UTF-8');

            if ($result['success']) {
                $app->enqueueMessage($message, $result['affected_rows'] > 0 ? 'success' : 'info');
            } else {
                $app->enqueueMessage(Text::sprintf('COM_CSQUIRKYDBFIXES_FIX_ERROR', $message), 'error');
            }
        } catch (\Exception $e) {
            $app->enqueueMessage(
                Text::sprintf('COM_CSQUIRKYDBFIXES_FIX_ERROR', htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8')),
                'error'
            );
        }

        $this->setRedirect(Route::_('index.php?option=com_csquirkydbfixes&view=fixes', false));
    }

    /**
     * Download a backup of tables affected by a fix
     *
     * @return  void
     *
     * @since   1.0.0
     */
    public function backup()
    {
        // Check for request forgeries
        Session::checkToken() or die(Text::_('JINVALID_TOKEN'));

        $app = Factory::getApplication();

        // Check for Super User access
        if (!$app->getIdentity()->authorise('core.admin')) {
            $app->enqueueMessage(Text::_('JERROR_ALERTNOAUTHOR'), 'error');
            $this->setRedirect(Route::_('index.php', false));

            return;
        }

        $fixId = $this->input->getCmd('fix_id', '');

        if (empty($fixId)) {
            $app->enqueueMessage(Text::_('COM_CSQUIRKYDBFIXES_ERROR_NO_FIX_SELECTED'), 'error');
            $this->setRedirect(Route::_('index.php?option=com_csquirkydbfixes&view=fixes', false));
            return;
        }

        /** @var \Cybersalt\Component\CsQuirkyDbFixes\Administrator\Model\FixesModel $model */
        $model = $this->getModel('Fixes');

        try {
            $backup = $model->getBackup($fixId);

            if ($backup['success']) {
                // Set headers for file download
                $app->setHeader('Content-Type', 'application/sql', true);
                $app->setHeader('Content-Disposition', 'attachment; filename="' . $backup['filename'] . '"', true);
                $app->setHeader('Cache-Control', 'no-cache, must-revalidate', true);
                $app->setHeader('Pragma', 'no-cache', true);
                $app->sendHeaders();

                echo $backup['content'];
                $app->close();
            } else {
                $app->enqueueMessage(htmlspecialchars($backup['message'], ENT_QUOTES, 'UTF-8'), 'error');
                $this->setRedirect(Route::_('index.php?option=com_csquirkydbfixes&view=fixes', false));
            }
        } catch (\Exception $e) {
            $app->enqueueMessage(htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8'), 'error');
            $this->setRedirect(Route::_('index.php?option=com_csquirkydbfixes&view=fixes', false));
        }
    }

}
