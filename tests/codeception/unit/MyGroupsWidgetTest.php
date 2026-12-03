<?php

/**
 * Group membership
 * @link https://github.com/cuzy-app/group-membership
 * @license https://github.com/cuzy-app/group-membership/blob/master/docs/LICENCE.md
 * @author [Marc FARRE](https://marc.fun) for [CUZY.app](https://www.cuzy.app)
 */

namespace humhub\modules\groupMembership\tests\codeception\unit;

use humhub\components\VueExtensions;
use humhub\events\VueExtensionsEvent;
use humhub\modules\groupMembership\widgets\MyGroups;
use yii\base\Event;

/**
 * The "My Groups" island registers its card type (requires the core `VueExtensions`)
 */
class MyGroupsWidgetTest extends GroupMembershipTestCase
{
    public function testThePageRegistersTheGroupCards(): void
    {
        if (!class_exists(VueExtensions::class)) {
            $this->markTestSkipped('Needs the core VueExtensions.');
        }
        $this->loginAs('User1');

        $types = [];
        $handler = static function (VueExtensionsEvent $event) use (&$types): void {
            $types[] = $event->area;
        };
        Event::on(VueExtensions::class, VueExtensions::EVENT_REGISTER, $handler);

        try {
            $html = MyGroups::widget();
        } finally {
            Event::off(VueExtensions::class, VueExtensions::EVENT_REGISTER, $handler);
        }

        $this->assertSame([MyGroups::CARD_TYPE], $types);
        $this->assertStringContainsString('group-membership-groups', $html);
        $this->assertStringContainsString('Groups of which I am a member', $html);
    }
}
