<?php

/**
 * Group membership
 * @link https://github.com/cuzy-app/group-membership
 * @license https://github.com/cuzy-app/group-membership/blob/master/docs/LICENCE.md
 * @author [Marc FARRE](https://marc.fun) for [CUZY.app]([REDACTED:CUZY_SEO_SITE])
 */

namespace humhub\modules\groupMembership\tests\codeception\unit;

use humhub\modules\groupMembership\models\Group;

/**
 * `models\User`: ordered groups and the list of groups a user can join
 */
class UserTest extends GroupMembershipTestCase
{
    public function testGroupsAreOrderedBySortOrderThenName(): void
    {
        $user = $this->user('User3');
        $this->createGroup('Zeta', ['sort_order' => 5])->addUser($user);
        $this->createGroup('Beta', ['sort_order' => 20])->addUser($user);
        $this->createGroup('Alpha', ['sort_order' => 20])->addUser($user);
        $this->createGroup('Omega', ['sort_order' => 1])->addUser($user);

        $names = array_map(static fn(Group $group) => $group->name, $this->user('User3')->groups);

        $this->assertSame(['Omega', 'Zeta', 'Alpha', 'Beta'], $names);
    }

    public function testGroupsAreModuleGroupModels(): void
    {
        $this->createGroup('Club')->addUser($this->user('User3'));

        $groups = $this->user('User3')->groups;

        $this->assertCount(1, $groups);
        $this->assertInstanceOf(Group::class, $groups[0]);
    }

    public function testGroupsCanJoinIsEmptyWithoutAnyPermission(): void
    {
        $this->createGroup('Club');
        $this->loginAs('User3');

        $this->assertSame([], $this->user('User3')->getGroupsCanJoin());
    }

    public function testGroupsCanJoinKeepsOnlyAuthorizedGroupsShownAtTheDirectoryAndNotYetJoined(): void
    {
        $open = $this->createGroup('Open', ['sort_order' => 30]);
        $hidden = $this->createGroup('Hidden', ['show_at_directory' => 0]);
        $closed = $this->createGroup('Closed');
        $joined = $this->createGroup('Joined');
        $first = $this->createGroup('Another open', ['sort_order' => 10]);
        foreach ([$open, $hidden, $joined, $first] as $group) {
            $this->allowSelfManagement($group);
        }
        $user = $this->loginAs('User3');
        $joined->addUser($user);

        $names = array_map(static fn(Group $group) => $group->name, $this->user('User3')->getGroupsCanJoin());

        $this->assertSame(['Another open', 'Open'], $names);
        $this->assertNotContains($closed->name, $names, 'No permission');
        $this->assertNotContains($hidden->name, $names, 'Not shown at the directory');
        $this->assertNotContains($joined->name, $names, 'Already a member');
    }

    public function testGroupsCanJoinIsEmptyForAGuest(): void
    {
        $group = $this->createGroup('Club');
        $this->allowSelfManagement($group);
        static::logout();

        $this->assertSame([], $this->user('User3')->getGroupsCanJoin());
    }
}
