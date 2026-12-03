<?php

/**
 * Group membership
 * @link https://github.com/cuzy-app/group-membership
 * @license https://github.com/cuzy-app/group-membership/blob/master/docs/LICENCE.md
 * @author [Marc FARRE](https://marc.fun) for [CUZY.app](https://www.cuzy.app)
 */

namespace humhub\modules\groupMembership\widgets;

use humhub\components\VueExtensions;
use humhub\modules\groupMembership\assets\GroupMembershipVueAsset;
use humhub\widgets\VueWidget;
use Yii;
use yii\helpers\Url;

/**
 * The groups of the "My Groups" page: a `<group-membership-groups>` island (`vue/GroupMembershipGroups.vue`) with the
 * groups the user is a member of and the groups the user may join, as entity cards without cover (card type
 * `group-membership.group`), each with its "Member" (leave) or "Join" button, from and through
 * `api/v2/group-membership/group`. Until it mounts, skeleton cards stand in.
 */
class MyGroups extends VueWidget
{
    /**
     * The card type of the groups (see {@see VueExtensions::register()})
     */
    public const CARD_TYPE = 'group-membership.group';

    /**
     * @inheritdoc
     */
    protected string $component = 'GroupMembershipGroups';

    /**
     * @inheritdoc
     */
    protected ?string $assetBundle = GroupMembershipVueAsset::class;

    /**
     * @inheritdoc
     */
    public function run()
    {
        VueExtensions::register($this->getView(), self::CARD_TYPE);

        return parent::run();
    }

    /**
     * @inheritdoc
     */
    protected function getProps(): array
    {
        return [
            'url' => Url::to(['/group-membership/api/group/index']),
            'labels' => [
                'member' => Yii::t('GroupMembershipModule.base', 'Groups of which I am a member'),
                'joinable' => Yii::t('GroupMembershipModule.base', 'Others groups I can join'),
                'noGroup' => Yii::t('GroupMembershipModule.base', 'You are not a member of any group.'),
                'noJoinable' => Yii::t('GroupMembershipModule.base', 'There is no other group you can join.'),
                'join' => Yii::t('GroupMembershipModule.base', 'Join'),
                'memberState' => Yii::t('GroupMembershipModule.base', 'Member'),
                'oneMember' => Yii::t('GroupMembershipModule.base', '1 member'),
                'members' => Yii::t('GroupMembershipModule.base', '{count} members', ['count' => '{count}']),
                'confirmJoin' => Yii::t('GroupMembershipModule.base', 'Become a member of the group {name}?'),
                'confirmLeave' => Yii::t('GroupMembershipModule.base', 'Leave the group {name}?'),
                'leave' => Yii::t('GroupMembershipModule.base', 'Leave'),
                'joined' => Yii::t('GroupMembershipModule.base', 'You are now a member of the group {name}.'),
                'left' => Yii::t('GroupMembershipModule.base', 'You have left the group {name}.'),
            ],
        ];
    }

    /**
     * @inheritdoc
     */
    protected function getOptions(): array
    {
        return ['class' => 'd-block'];
    }

    /**
     * @inheritdoc
     */
    protected function getPlaceholder(): string
    {
        $card = '<div class="entity-grid-cell entity-grid-cell-skeleton">'
            . '<div class="card entity-card entity-card-skeleton placeholder-glow" aria-hidden="true">'
            . '<div class="entity-card-header"><span class="placeholder entity-card-skeleton-title"></span><span class="placeholder entity-card-skeleton-subtitle"></span></div>'
            . '<div class="entity-card-body"><span class="placeholder entity-card-skeleton-line"></span><span class="placeholder entity-card-skeleton-line entity-card-skeleton-line-short"></span></div>'
            . '<div class="entity-card-footer"><span class="placeholder entity-card-skeleton-action"></span></div>'
            . '</div></div>';

        return '<div class="entity-browser"><div class="entity-grid"><div class="entity-grid-cells" aria-busy="true">'
            . str_repeat($card, 3)
            . '</div></div></div>';
    }
}
