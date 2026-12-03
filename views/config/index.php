<?php
/**
 * Group membership
 * @link https://github.com/cuzy-app/group-membership
 * @license https://github.com/cuzy-app/group-membership/blob/master/docs/LICENCE.md
 * @author [Marc FARRE](https://marc.fun) for [CUZY.app](https://www.cuzy.app)
 */

/* @var $this View */

use humhub\components\View;
use humhub\helpers\Html;
use humhub\modules\groupMembership\Module;
use humhub\widgets\ContentCard;

/** @var Module $module */
$module = Yii::$app->getModule('group-membership');
?>
<?php ContentCard::begin([
    'title' => $module->getName(),
    'description' => Html::encode($module->getDescription()),
]) ?>
    <div class="alert alert-info cuzy-free-module-info" role="alert">
        This module was created and is maintained by
        <a href="https://www.cuzy.app/"
           target="_blank">CUZY.app (view other modules)</a>.
        <br>
        It's free, but it's the result of a lot of design and maintenance work over time.
        <br>
        If it's useful to you, please consider
        <a href="https://www.cuzy.app/checkout/donate/"
           target="_blank">making a donation</a>
        or
        <a href="https://github.com/cuzy-app/group-membership"
           target="_blank">participating in the code</a>.
        Thanks!
    </div>

    <p>
        To allow users to become member of a group themselves, go to
        "Administration" -> "Users" -> "Groups" -> Menu of the group -> "Permissions".
    </p>

    <p class="mb-0">
        Users can manage their groups in "My Settings" -> "My groups".
    </p>
<?php ContentCard::end() ?>
