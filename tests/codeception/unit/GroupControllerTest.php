<?php

/**
 * Group membership
 * @link https://github.com/cuzy-app/group-membership
 * @license https://github.com/cuzy-app/group-membership/blob/master/docs/LICENCE.md
 * @author [Marc FARRE](https://marc.fun) for [CUZY.app](https://www.cuzy.app)
 */

namespace humhub\modules\groupMembership\tests\codeception\unit;

use humhub\modules\groupMembership\controllers\api\GroupController;
use Yii;
use yii\web\ForbiddenHttpException;
use yii\web\NotFoundHttpException;

/**
 * The groups API of "My Groups" (`api/v2/group-membership/group`): the rules are enforced server side, whatever the
 * buttons displayed
 */
class GroupControllerTest extends GroupMembershipTestCase
{
    protected function tearDown(): void
    {
        Yii::$app->request->setQueryParams([]);
        parent::tearDown();
    }

    private function controller(): GroupController
    {
        return new GroupController('group', Yii::$app->getModule('group-membership'));
    }

    private function index(string $membership): array
    {
        Yii::$app->request->setQueryParams(['membership' => $membership]);

        return $this->controller()->actionIndex();
    }

    public function testIndexListsGroupsOfTheUserAndTheOnesHeCanJoin(): void
    {
        $joinable = $this->createGroup('Joinable');
        $mine = $this->createGroup('Mine');
        $this->createGroup('Forbidden');
        $this->allowSelfManagement($joinable);
        $this->allowSelfManagement($mine);
        $user = $this->loginAs('User1');
        $mine->addUser($user);

        $member = $this->index(GroupController::MEMBERSHIP_MEMBER);
        $this->assertSame(['Mine', 'Users'], array_column($member['results'], 'name'));
        $this->assertSame(2, $member['total']);
        $this->assertSame(1, $member['pages']);
        $this->assertSame(['id', 'name', 'description', 'memberCount', 'isMember', 'canJoin', 'canLeave'], array_keys($member['results'][0]));
        $this->assertTrue($member['results'][0]['canLeave'], 'another group is left');
        $this->assertFalse($member['results'][1]['canLeave'], 'Users: no self management');

        $joinableList = $this->index(GroupController::MEMBERSHIP_JOINABLE);
        $this->assertSame(['Joinable'], array_column($joinableList['results'], 'name'));
        $this->assertTrue($joinableList['results'][0]['canJoin']);

        $this->index('other');
        $this->assertSame(422, Yii::$app->response->statusCode);
        Yii::$app->response->statusCode = 200;
    }

    public function testJoinAnAuthorizedGroup(): void
    {
        $group = $this->createGroup('Club');
        $this->allowSelfManagement($group);
        $this->loginAs('User3');

        $state = $this->controller()->actionJoin($group->id);

        $this->assertTrue($state['isMember']);
        $this->assertSame(1, $state['memberCount']);
        $this->assertSame(['Club'], $this->groupNames('User3'));
    }

    public function testJoinIsForbiddenWithoutPermission(): void
    {
        $group = $this->createGroup('Club');
        $this->loginAs('User3');

        $this->expectException(ForbiddenHttpException::class);
        try {
            $this->controller()->actionJoin($group->id);
        } finally {
            $this->assertSame([], $this->groupNames('User3'));
        }
    }

    public function testJoinAnUnknownGroupIsNotFound(): void
    {
        $this->loginAs('User3');

        $this->expectException(NotFoundHttpException::class);
        $this->controller()->actionJoin(999999);
    }

    public function testLeaveAGroup(): void
    {
        $group = $this->createGroup('Club');
        $this->allowSelfManagement($group);
        $user = $this->loginAs('User1');
        $group->addUser($user);
        $this->assertSame(['Club', 'Users'], $this->groupNames('User1'));

        $state = $this->controller()->actionLeave($group->id);

        $this->assertFalse($state['isMember']);
        $this->assertTrue($state['canJoin']);
        $this->assertSame(['Users'], $this->groupNames('User1'));
    }

    public function testLeaveKeepsTheLastGroup(): void
    {
        $group = $this->createGroup('Club');
        $this->allowSelfManagement($group);
        $user = $this->loginAs('User3');
        $group->addUser($user);

        $this->expectException(ForbiddenHttpException::class);
        try {
            $this->controller()->actionLeave($group->id);
        } finally {
            $this->assertSame(['Club'], $this->groupNames('User3'));
        }
    }

    public function testLeaveIsForbiddenWithoutPermission(): void
    {
        $group = $this->createGroup('Club');
        $user = $this->loginAs('User1');
        $group->addUser($user);

        $this->expectException(ForbiddenHttpException::class);
        try {
            $this->controller()->actionLeave($group->id);
        } finally {
            $this->assertSame(['Club', 'Users'], $this->groupNames('User1'));
        }
    }

    public function testJoinAndLeaveAreIdempotent(): void
    {
        $group = $this->createGroup('Club');
        $this->allowSelfManagement($group);
        $user = $this->loginAs('User3');

        $this->controller()->actionLeave($group->id);
        $this->controller()->actionJoin($group->id);
        $this->controller()->actionJoin($group->id);

        $this->assertSame(['Club'], $this->groupNames('User3'));
    }

    public function testGuestsHaveNoGroups(): void
    {
        static::logout();

        $this->expectException(NotFoundHttpException::class);
        $this->index(GroupController::MEMBERSHIP_MEMBER);
    }
}
