<?php

/**
 * Group membership
 * @link https://www.cuzy.app
 * @license https://www.cuzy.app/cuzy-license
 * @author [Marc FARRE](https://marc.fun)
 */

use humhub\components\Event;
use humhub\components\View;
use humhub\modules\groupMembership\widgets\MyGroups;
use humhub\widgets\PageHeader;

/* @var $this View */

?>
<div id="user-groups-membership" class="d-flex flex-column gap-3">
    <?= PageHeader::title(Yii::t('GroupMembershipModule.base', 'My Groups')) ?>

    <?= MyGroups::widget() ?>

    <?php
    // Extension point of other modules (HTML after the groups)
    $evt = new Event();
    Event::trigger($this, 'groupMembershipViewAfterMyGroups', $evt);
    echo $evt->result;
    ?>
</div>
