<?php

namespace tests\codeception\unit;

use humhub\components\View;
use humhub\modules\mail\assets\MailNotificationAsset;
use humhub\modules\mail\widgets\NotificationInbox;
use tests\codeception\_support\HumHubDbTestCase;

class NotificationInboxTest extends HumHubDbTestCase
{
    public function testMessagesLinkIsNamedByVisuallyHiddenText()
    {
        $this->becomeUser('User1');

        $html = NotificationInbox::widget();

        $this->assertMatchesRegularExpression(
            '#<a href="\#" id="icon-messages"[^>]*>.*<span class="visually-hidden">Conversations<span id="icon-messages-count"></span></span></a>#s',
            $html,
        );
        $this->assertDoesNotMatchRegularExpression('#id="icon-messages"[^>]*aria-label#', $html);
    }

    public function testBadgeIsHiddenFromScreenReaders()
    {
        $this->becomeUser('User1');

        $html = NotificationInbox::widget();

        $this->assertMatchesRegularExpression('#<[^>]*id="badge-messages"[^>]*aria-hidden="true"#', $html);
    }

    public function testUnreadCountTextIsPassedToTheScript()
    {
        $view = new class extends View {
            public array $registered = [];

            public function registerJsConfig($module, $params = null)
            {
                $this->registered = array_merge($this->registered, is_array($module) ? $module : [$module => $params]);
            }
        };

        MailNotificationAsset::register($view);

        $this->assertSame('{count} unread', $view->registered['mail.notification']['text']['unreadCount'] ?? null);
    }
}
