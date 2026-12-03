<?php

/**
 * Group membership
 * @link https://github.com/cuzy-app/group-membership
 * @license https://github.com/cuzy-app/group-membership/blob/master/docs/LICENCE.md
 * @author [Marc FARRE](https://marc.fun) for [CUZY.app](https://www.cuzy.app)
 */

namespace humhub\modules\groupMembership\controllers;

use humhub\modules\user\components\BaseAccountController;

class UserController extends BaseAccountController
{
    /**
     * The "My Groups" page: the groups of the user and the groups the user may join, as cards of a Vue island
     * (`widgets\MyGroups`), which joins and leaves them through `api/v2/group-membership/group/<id>/membership`.
     * @return string
     */
    public function actionIndex()
    {
        return $this->render('index');
    }
}
