<?php
/**
* @package		plg_rjuserd
* @copyright	Copyright (C) 2015-2026 RJCreations. All rights reserved.
* @license		GNU General Public License version 3 or later; see LICENSE.txt
* @since		1.3.2
*/
namespace RJCreations\Plugin\System\Rjuserd\Extension;

defined('_JEXEC') or die;

use Joomla\CMS\Plugin\CMSPlugin;
use Joomla\CMS\Event\User;
use Joomla\CMS\Event\Model;
use Joomla\Event\Event;
use Joomla\Event\SubscriberInterface;
use Joomla\Filesystem\Folder;

class Rjuserd extends CMSPlugin implements SubscriberInterface
{

	public static function getSubscribedEvents (): array
	{
		return [
			'onRjuserDatapath' => 'onRjuserDatapath',
			'onRjuserDatapathD' => 'onRjuserDatapath',
			'onUserAfterDelete' => 'onUserAfterDelete',
			'onUserAfterDeleteGroup' => 'onUserAfterDeleteGroup'
		];
	}

	// respond to both dispatched event and legacy triggerEvent
	public function onRjuserDatapath (Event $event): void
	{
		if ($event) {
			$basepath = trim($this->params->get('datapath', 'userstor'), '/');
			if ($event->getName() == 'onRjuserDatapath') {
				$event->setArgument('result', [$basepath]);
			} else {
				$event->setArgument('base', $basepath);
			}
		}
	}

	public function onRjuserDatapathL (): string
	{
		return trim($this->params->get('datapath', 'userstor'), '/');
	}

	public function onUserAfterDelete (User\AfterDeleteEvent $event): void
	{
		$user = $event->getUser();
		$this->_delFolder('/@' . $user['id']);
	}

	public function onUserAfterDeleteGroup (Model\AfterDeleteEvent $event): void
	{
		$group = $event->getItem();
		$this->_delFolder('/_' . $group->id);
	}

	private function _delFolder ($fold)
	{
		if ($this->params->get('usrdeldata', '0') == '1') {
			$udf = JPATH_SITE .'/'. $this->params->get('datapath', 'userstor') . $fold;
			if (Folder::exists($udf)) Folder::delete($udf);
		}
	}

}