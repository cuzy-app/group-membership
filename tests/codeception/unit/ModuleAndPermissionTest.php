<?php

/**
 * Group membership
 * @link https://github.com/cuzy-app/group-membership
 * @license https://github.com/cuzy-app/group-membership/blob/master/docs/LICENCE.md
 * @author [Marc FARRE](https://marc.fun) for [CUZY.app]([REDACTED:CUZY_SEO_SITE])
 */

namespace humhub\modules\groupMembership\tests\codeception\unit;

use humhub\libs\BasePermission;
use humhub\modules\groupMembership\Module;
use humhub\modules\groupMembership\permissions\UsersManageTheirMembership;
use humhub\modules\user\models\User;
use Yii;

/**
 * Module class and the permission it registers
 */
class ModuleAndPermissionTest extends GroupMembershipTestCase
{
    private function getGroupMembershipModule(): Module
    {
        return Yii::$app->getModule('group-membership');
    }

    public function testModuleRegistersOnlyTheGlobalPermission(): void
    {
        $module = $this->getGroupMembershipModule();

        $permissions = $module->getPermissions();
        $this->assertCount(1, $permissions);
        $this->assertInstanceOf(UsersManageTheirMembership::class, $permissions[0]);

        $this->assertSame([], $module->getPermissions($this->user('Admin')), 'No permission for content containers');
    }

    public function testPermissionIsFoundByThePermissionManager(): void
    {
        $permission = Yii::$app->user->getPermissionManager()->getById('users_manage_their_membership', 'group-membership');

        $this->assertInstanceOf(UsersManageTheirMembership::class, $permission);
        $this->assertSame('group-membership', $permission->getModuleId());
    }

    public function testPermissionIsDeniedByDefaultForEveryGroup(): void
    {
        $permission = new UsersManageTheirMembership();

        foreach ([1, 2, 3, 4] as $groupId) {
            $this->assertSame(BasePermission::STATE_DENY, $permission->getDefaultState($groupId), "Group $groupId");
        }
    }

    public function testStateOfUsersAndGuestGroupsCannotBeChanged(): void
    {
        $permission = new UsersManageTheirMembership();

        $this->assertFalse($permission->canChangeState(User::USERGROUP_USER));
        $this->assertFalse($permission->canChangeState(User::USERGROUP_GUEST));
        $this->assertTrue($permission->canChangeState(2));
        $this->assertTrue($permission->canChangeState(3));
    }

    public function testPermissionHasATitleAndADescription(): void
    {
        $permission = new UsersManageTheirMembership();

        $this->assertNotEmpty($permission->getTitle());
        $this->assertNotEmpty($permission->getDescription());
    }

    public function testConfigUrlPointsToTheConfigController(): void
    {
        $this->assertStringContainsString('group-membership%2Fconfig', $this->getGroupMembershipModule()->getConfigUrl());
    }
}
