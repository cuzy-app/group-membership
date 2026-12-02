<?php

/**
 * Group membership
 * @link https://github.com/cuzy-app/group-membership
 * @license https://github.com/cuzy-app/group-membership/blob/master/docs/LICENCE.md
 * @author [Marc FARRE](https://marc.fun) for [CUZY.app]([REDACTED:CUZY_SEO_SITE])
 */

namespace humhub\modules\groupMembership\tests\codeception\unit;

use humhub\libs\BasePermission;
use humhub\modules\groupMembership\models\Group;
use humhub\modules\groupMembership\models\User;
use humhub\modules\groupMembership\permissions\UsersManageTheirMembership;
use tests\codeception\_support\HumHubDbTestCase;
use Yii;

/**
 * Base class of the module tests.
 *
 * Core fixtures (see `protected/humhub/modules/user/tests/codeception/fixtures/data`):
 *  - Admin (group Administrator), User1 (group Users), User2 (group Moderators), User3 (no group)
 *
 * Created here: nothing; the tests create the groups they need with `createGroup()`.
 */
abstract class GroupMembershipTestCase extends HumHubDbTestCase
{
    /**
     * @param array $attributes e.g. ['show_at_directory' => 0, 'sort_order' => 10]
     */
    protected function createGroup(string $name, array $attributes = []): Group
    {
        $group = new Group();
        $group->name = $name;
        $group->description = $name . ' description';
        $group->show_at_directory = 1;
        $group->notify_users = 0;
        $group->setAttributes($attributes, false);
        $this->assertTrue($group->save(), 'Group saved: ' . json_encode($group->getErrors()));

        return Group::findOne($group->id);
    }

    protected function allowSelfManagement(Group $group, string $state = BasePermission::STATE_ALLOW): void
    {
        static::setGroupPermission($group->id, new UsersManageTheirMembership(), $state);
    }

    protected function user(string $username): User
    {
        return User::findOne(['username' => $username]);
    }

    /**
     * Logs in as the given user and returns the user reloaded as the module's User model
     */
    protected function loginAs(string $username): User
    {
        static::becomeUser($username);

        return $this->user($username);
    }

    /**
     * @return string[] sorted names of the groups of the user
     */
    protected function groupNames(string $username): array
    {
        $names = Group::find()
            ->innerJoin('group_user', 'group_user.group_id = group.id')
            ->innerJoin('user', 'user.id = group_user.user_id')
            ->where(['user.username' => $username])
            ->select('group.name')
            ->column();
        sort($names);

        return $names;
    }
}
