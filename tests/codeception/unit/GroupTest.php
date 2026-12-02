<?php

/**
 * Group membership
 * @link https://github.com/cuzy-app/group-membership
 * @license https://github.com/cuzy-app/group-membership/blob/master/docs/LICENCE.md
 * @author [Marc FARRE](https://marc.fun) for [CUZY.app]([REDACTED:CUZY_SEO_SITE])
 */

namespace humhub\modules\groupMembership\tests\codeception\unit;

use humhub\libs\BasePermission;

/**
 * The rules of `models\Group`: who can join or leave a group by himself
 */
class GroupTest extends GroupMembershipTestCase
{
    public function testUsersCannotManageTheirMembershipByDefault(): void
    {
        $group = $this->createGroup('Club');

        $this->assertFalse($group->usersManageTheirMembership());
    }

    public function testPermissionIsPerGroup(): void
    {
        $club = $this->createGroup('Club');
        $choir = $this->createGroup('Choir');

        $this->allowSelfManagement($club);

        $this->assertTrue($club->usersManageTheirMembership());
        $this->assertFalse($choir->usersManageTheirMembership());
    }

    public function testExplicitDenyAndResetToDefault(): void
    {
        $group = $this->createGroup('Club');

        $this->allowSelfManagement($group);
        $this->assertTrue($group->usersManageTheirMembership());

        $this->allowSelfManagement($group, BasePermission::STATE_DENY);
        $this->assertFalse($group->usersManageTheirMembership());

        $this->allowSelfManagement($group);
        $this->allowSelfManagement($group, '');
        $this->assertFalse($group->usersManageTheirMembership(), 'An empty state restores the default (denied)');
    }

    public function testGuestCannotBecomeMemberNorLeave(): void
    {
        $group = $this->createGroup('Club');
        $this->allowSelfManagement($group);
        static::logout();

        $this->assertFalse($group->canSelfBecomeMember());
        $this->assertFalse($group->canSelfRemoveMembership());
    }

    public function testCanBecomeMemberWhenAllowedAndNotYetMember(): void
    {
        $group = $this->createGroup('Club');
        $this->allowSelfManagement($group);
        $this->loginAs('User1');

        $this->assertTrue($group->canSelfBecomeMember());
    }

    public function testCannotBecomeMemberWithoutPermission(): void
    {
        $group = $this->createGroup('Club');
        $this->loginAs('User1');

        $this->assertFalse($group->canSelfBecomeMember());
    }

    public function testCannotBecomeMemberWhenAlreadyMember(): void
    {
        $group = $this->createGroup('Club');
        $this->allowSelfManagement($group);
        $user = $this->loginAs('User1');
        $this->assertTrue($group->addUser($user));

        $this->assertFalse($group->canSelfBecomeMember());
    }

    public function testCanSelfBecomeMemberCanBeEvaluatedForAnotherUser(): void
    {
        $group = $this->createGroup('Club');
        $this->allowSelfManagement($group);
        $this->loginAs('User1');
        $this->assertTrue($group->addUser($this->user('User1')));

        $this->assertFalse($group->canSelfBecomeMember(), 'The logged in user is a member');
        $this->assertTrue($group->canSelfBecomeMember($this->user('User3')), 'User3 is not');
        $this->assertFalse($group->canSelfBecomeMember($this->user('User1')));
    }

    public function testCannotLeaveWhenMemberOfOnlyThisGroup(): void
    {
        $group = $this->createGroup('Club');
        $this->allowSelfManagement($group);
        $user = $this->loginAs('User3');
        $this->assertSame([], $this->groupNames('User3'));
        $this->assertTrue($group->addUser($user));

        $this->assertSame(['Club'], $this->groupNames('User3'));
        $this->assertFalse($group->canSelfRemoveMembership());
    }

    public function testCanLeaveWhenMemberOfAnotherGroupToo(): void
    {
        $group = $this->createGroup('Club');
        $this->allowSelfManagement($group);
        $user = $this->loginAs('User1'); // already in the group "Users"
        $this->assertTrue($group->addUser($user));

        $this->assertTrue($group->canSelfRemoveMembership());
    }

    public function testCannotLeaveWithoutPermission(): void
    {
        $group = $this->createGroup('Club');
        $user = $this->loginAs('User1');
        $this->assertTrue($group->addUser($user));

        $this->assertFalse($group->canSelfRemoveMembership());
    }

    public function testCannotLeaveAGroupOfWhichNotMember(): void
    {
        $group = $this->createGroup('Club');
        $this->allowSelfManagement($group);
        $this->loginAs('User1');

        $this->assertFalse($group->canSelfRemoveMembership());
    }

    public function testCanSelfRemoveMembershipCanBeEvaluatedForAnotherUser(): void
    {
        $group = $this->createGroup('Club');
        $this->allowSelfManagement($group);
        $this->loginAs('User3');
        $this->assertTrue($group->addUser($this->user('User1')));
        $this->assertTrue($group->addUser($this->user('User3')));

        $this->assertTrue($group->canSelfRemoveMembership($this->user('User1')), 'User1 is also in "Users"');
        $this->assertFalse($group->canSelfRemoveMembership($this->user('User3')), 'Club is the only group of User3');
        $this->assertFalse($group->canSelfRemoveMembership($this->user('User2')), 'User2 is not a member');
    }
}
