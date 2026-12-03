<?php

/**
 * Group membership
 * @link https://github.com/cuzy-app/group-membership
 * @license https://github.com/cuzy-app/group-membership/blob/master/docs/LICENCE.md
 * @author [Marc FARRE](https://marc.fun) for [CUZY.app](https://www.cuzy.app)
 */

use humhub\modules\groupMembership\Events;
use humhub\modules\user\widgets\AccountMenu;

/** @noinspection MissedFieldInspection */
return [
    'id' => 'group-membership',
    'class' => 'humhub\modules\groupMembership\Module',
    'namespace' => 'humhub\modules\groupMembership',
    'urlManagerRules' => [
        ['pattern' => 'api/v2/group-membership/group', 'route' => 'group-membership/api/group/index', 'verb' => ['GET', 'HEAD']],
        ['pattern' => 'api/v2/group-membership/group/<id:\d+>/membership', 'route' => 'group-membership/api/group/join', 'verb' => 'PUT'],
        ['pattern' => 'api/v2/group-membership/group/<id:\d+>/membership', 'route' => 'group-membership/api/group/leave', 'verb' => 'DELETE'],
    ],
    'events' => [
        [
            'class' => AccountMenu::class,
            'event' => AccountMenu::EVENT_INIT,
            'callback' => [Events::class, 'onUserAccountMenuInit'],
        ],
    ],
];
