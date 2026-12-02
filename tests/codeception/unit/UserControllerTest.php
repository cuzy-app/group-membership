<?php

/**
 * Group membership
 * @link https://github.com/cuzy-app/group-membership
 * @license https://github.com/cuzy-app/group-membership/blob/master/docs/LICENCE.md
 * @author [Marc FARRE](https://marc.fun) for [CUZY.app]([REDACTED:CUZY_SEO_SITE])
 */

namespace humhub\modules\groupMembership\tests\codeception\unit;

use humhub\modules\groupMembership\controllers\UserController;
use Yii;
use yii\base\InlineAction;
use yii\web\HttpException;
use yii\web\Response;

/**
 * The actions of "My groups": the rules are enforced server side, whatever the buttons displayed
 */
class UserControllerTest extends GroupMembershipTestCase
{
    private ?string $requestMethod = null;

    protected function setUp(): void
    {
        parent::setUp();
        $this->requestMethod = $_SERVER['REQUEST_METHOD'] ?? null;
        $_SERVER['REQUEST_METHOD'] = 'POST';
        Yii::$app->controller = new \yii\web\Controller('test', Yii::$app);
        Yii::$app->request->setUrl('/index-test.php?r=test');
    }

    protected function tearDown(): void
    {
        if ($this->requestMethod === null) {
            unset($_SERVER['REQUEST_METHOD']);
        } else {
            $_SERVER['REQUEST_METHOD'] = $this->requestMethod;
        }

        parent::tearDown();
    }

    private function controller(): UserController
    {
        return new UserController('user', Yii::$app->getModule('group-membership'));
    }

    public function testAddMembershipJoinsAnAuthorizedGroup(): void
    {
        $group = $this->createGroup('Club');
        $this->allowSelfManagement($group);
        $this->loginAs('User3');

        $response = $this->controller()->actionAddMembership($group->id);

        $this->assertInstanceOf(Response::class, $response);
        $this->assertSame(['Club'], $this->groupNames('User3'));
    }

    public function testAddMembershipIgnoresAGroupWithoutPermission(): void
    {
        $group = $this->createGroup('Club');
        $this->loginAs('User3');

        $response = $this->controller()->actionAddMembership($group->id);

        $this->assertInstanceOf(Response::class, $response, 'Redirected anyway');
        $this->assertSame([], $this->groupNames('User3'));
    }

    public function testAddMembershipIgnoresAnUnknownGroup(): void
    {
        $this->loginAs('User3');

        $response = $this->controller()->actionAddMembership(999999);

        $this->assertInstanceOf(Response::class, $response);
        $this->assertSame([], $this->groupNames('User3'));
    }

    public function testCancelMembershipLeavesAGroup(): void
    {
        $group = $this->createGroup('Club');
        $this->allowSelfManagement($group);
        $user = $this->loginAs('User1');
        $group->addUser($user);
        $this->assertSame(['Club', 'Users'], $this->groupNames('User1'));

        $response = $this->controller()->actionCancelMembership($group->id);

        $this->assertInstanceOf(Response::class, $response);
        $this->assertSame(['Users'], $this->groupNames('User1'));
    }

    public function testCancelMembershipKeepsTheLastGroup(): void
    {
        $group = $this->createGroup('Club');
        $this->allowSelfManagement($group);
        $user = $this->loginAs('User3');
        $group->addUser($user);

        $this->controller()->actionCancelMembership($group->id);

        $this->assertSame(['Club'], $this->groupNames('User3'));
    }

    public function testCancelMembershipIgnoresAGroupWithoutPermission(): void
    {
        $group = $this->createGroup('Club');
        $user = $this->loginAs('User1');
        $group->addUser($user);

        $this->controller()->actionCancelMembership($group->id);

        $this->assertSame(['Club', 'Users'], $this->groupNames('User1'));
    }

    public function testCancelMembershipIgnoresAnUnknownGroup(): void
    {
        $this->loginAs('User1');

        $response = $this->controller()->actionCancelMembership(999999);

        $this->assertInstanceOf(Response::class, $response);
        $this->assertSame(['Users'], $this->groupNames('User1'));
    }

    public function testStateChangingActionsRefuseGetRequests(): void
    {
        $group = $this->createGroup('Club');
        $this->allowSelfManagement($group);
        $this->loginAs('User3');
        $_SERVER['REQUEST_METHOD'] = 'GET';

        foreach (['actionAddMembership', 'actionCancelMembership'] as $action) {
            try {
                $this->controller()->$action($group->id);
                $this->fail("$action must refuse GET requests");
            } catch (HttpException $e) {
                $this->assertSame(405, $e->statusCode);
            }
        }
        $this->assertSame([], $this->groupNames('User3'));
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

        $controller = $this->controller();
        Yii::$app->controller = $controller;
        $controller->action = new InlineAction('index', $controller, 'actionIndex');

        $html = $controller->actionIndex();

        $this->assertStringContainsString('Mine', $html);
        $this->assertStringContainsString('Joinable', $html);
        $this->assertStringNotContainsString('Forbidden', $html);
        $this->assertStringContainsString('add-membership', $html);
        $this->assertStringContainsString('cancel-membership', $html);
    }

    public function testIndexIsNotFoundForAGuest(): void
    {
        static::logout();

        try {
            $this->controller()->actionIndex();
            $this->fail('A guest has no groups page');
        } catch (HttpException $e) {
            $this->assertSame(404, $e->statusCode);
        }
    }
}
