<?php

/**
 * Group membership
 * @link https://github.com/cuzy-app/group-membership
 * @license https://github.com/cuzy-app/group-membership/blob/master/docs/LICENCE.md
 * @author [Marc FARRE](https://marc.fun) for [CUZY.app](https://www.cuzy.app)
 */

namespace humhub\modules\groupMembership\controllers\api;

use humhub\components\api\BaseController;
use humhub\modules\groupMembership\models\Group;
use humhub\modules\groupMembership\models\User;
use Yii;
use yii\filters\VerbFilter;
use yii\helpers\ArrayHelper;
use yii\web\ForbiddenHttpException;
use yii\web\NotFoundHttpException;

/**
 * The groups of the current user, consumed by the "My Groups" page (`vue/GroupMembershipGroups.vue`):
 * `GET group-membership/group?membership=member` lists the groups the user is a member of,
 * `?membership=joinable` the other groups (shown in the directory) the user may join; `PUT` /
 * `DELETE group-membership/group/<id>/membership` joins or leaves a group the users manage their membership of,
 * and answer the group's new state ({@see self::serialize()}).
 */
class GroupController extends BaseController
{
    public const MEMBERSHIP_MEMBER = 'member';
    public const MEMBERSHIP_JOINABLE = 'joinable';

    /**
     * @inheritdoc
     */
    protected bool $allowSessionAuth = true;

    /**
     * @inheritdoc
     */
    protected array $scopes = ['index' => 'account:read', '*' => 'account:write'];

    /**
     * @inheritdoc
     */
    public function behaviors()
    {
        return ArrayHelper::merge(parent::behaviors(), [
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'index' => ['GET', 'HEAD'],
                    'join' => ['PUT'],
                    'leave' => ['DELETE'],
                ],
            ],
        ]);
    }

    /**
     * The groups of a `membership` (`member` or `joinable`), in the order of the directory (sort order, name), in
     * the paginated envelope `{results, total, page, pageSize, pages}` — all on one page: a platform has a few groups.
     */
    public function actionIndex()
    {
        $user = $this->currentUser();
        $membership = Yii::$app->request->get('membership', self::MEMBERSHIP_MEMBER);

        if ($membership === self::MEMBERSHIP_MEMBER) {
            $groups = $user->groups;
        } elseif ($membership === self::MEMBERSHIP_JOINABLE) {
            $groups = $user->getGroupsCanJoin();
        } else {
            return $this->validationErrors(['membership' => [Yii::t('base', 'Invalid value.')]]);
        }

        $results = array_map(fn(Group $group) => self::serialize($group, $user), $groups);

        return [
            'results' => $results,
            'total' => count($results),
            'page' => 1,
            'pageSize' => max(1, count($results)),
            'pages' => 1,
        ];
    }

    /**
     * Joins a group the users manage their membership of; idempotent.
     */
    public function actionJoin($id)
    {
        $user = $this->currentUser();
        $group = $this->findGroup((int)$id);

        if (!$group->isMember($user)) {
            if (!$group->canSelfBecomeMember($user)) {
                throw new ForbiddenHttpException();
            }
            $group->addUser($user);
        }

        return self::serialize($group, $user);
    }

    /**
     * Leaves a group the users manage their membership of, unless it is the user's only group; idempotent.
     */
    public function actionLeave($id)
    {
        $user = $this->currentUser();
        $group = $this->findGroup((int)$id);

        if ($group->isMember($user)) {
            if (!$group->canSelfRemoveMembership($user)) {
                throw new ForbiddenHttpException();
            }
            $group->removeUser($user);
        }

        return self::serialize($group, $user);
    }

    /**
     * A group as the cards show it: `{id, name, description, memberCount, isMember, canJoin, canLeave}`.
     */
    public static function serialize(Group $group, User $user): array
    {
        $isMember = $group->isMember($user);

        return [
            'id' => $group->id,
            'name' => $group->name,
            'description' => (string)$group->description,
            'memberCount' => (int)$group->getGroupUsers()->count(),
            'isMember' => $isMember,
            'canJoin' => !$isMember && $group->canSelfBecomeMember($user),
            'canLeave' => $isMember && $group->canSelfRemoveMembership($user),
        ];
    }

    private function currentUser(): User
    {
        $user = User::findOne(['id' => Yii::$app->user->id]);
        if ($user === null) {
            throw new NotFoundHttpException('User not found');
        }

        return $user;
    }

    private function findGroup(int $id): Group
    {
        $group = Group::findOne(['id' => $id]);
        if ($group === null) {
            throw new NotFoundHttpException('Group not found');
        }

        return $group;
    }
}
