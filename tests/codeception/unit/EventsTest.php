<?php

/**
 * Group membership
 * @link https://github.com/cuzy-app/group-membership
 * @license https://github.com/cuzy-app/group-membership/blob/master/docs/LICENCE.md
 * @author [Marc FARRE](https://marc.fun) for [CUZY.app]([REDACTED:CUZY_SEO_SITE])
 */

namespace humhub\modules\groupMembership\tests\codeception\unit;

use humhub\modules\groupMembership\Events;
use humhub\modules\ui\menu\MenuLink;
use humhub\modules\user\widgets\AccountMenu;
use yii\base\Event;

/**
 * The "My groups" entry of the account menu
 */
class EventsTest extends GroupMembershipTestCase
{
    public function testAccountMenuGetsTheMyGroupsEntry(): void
    {
        $this->loginAs('User1');

        $menu = new AccountMenu();

        $entry = $menu->getEntryById('directory-groups');
        $this->assertInstanceOf(MenuLink::class, $entry);
        $this->assertSame('My groups', $entry->getLabel());
        $this->assertSame(['/group-membership/user/index'], $entry->getUrl(false));
        $this->assertSame(1000, $entry->getSortOrder());
        $this->assertTrue($entry->isVisible());
    }

    public function testHandlerAddsTheEntryToTheMenuSender(): void
    {
        $this->loginAs('User1');
        $menu = new AccountMenu();
        $this->assertTrue($menu->removeEntry($menu->getEntryById('directory-groups')));
        $this->assertNull($menu->getEntryById('directory-groups'));

        Events::onUserAccountMenuInit(new Event(['sender' => $menu]));

        $this->assertNotNull($menu->getEntryById('directory-groups'));
    }
}
