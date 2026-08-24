<?php
/**
* @package		plg_rjuserd
* @copyright	Copyright (C) 2015-2024 RJCreations. All rights reserved.
* @license		GNU General Public License version 3 or later; see LICENSE.txt
* @since		1.2.0
*/
namespace RJCreations\Plugin\System\Rjuserd\Extension;

defined('_JEXEC') or die;

use Joomla\CMS\Plugin\CMSPlugin;
use Joomla\CMS\Filesystem\Folder;

class Rjuserd extends CMSPlugin
{

	public function onRjuserDatapath ()
	{
		return trim($this->params->get('datapath', 'userstor'), '/');
	}

	public function onUserAfterDelete ($user, $success, $msg)
	{
		if ($success) {
			$this->_delFolder('/@' . $user['id']);
		}
	}

	public function onUserAfterDeleteGroup ($group, $success, $msg)
	{
		if ($success) {
			$this->_delFolder('/_' . $group['id']);
		}
	}

	private function _delFolder ($fold)
	{
		if ($this->params->get('usrdeldata', '0') == '1') {
			$udf = JPATH_SITE .'/'. $this->onRjuserDatapath() . $fold;
			if (Folder::exists($udf)) Folder::delete($udf);
		}
	}

}