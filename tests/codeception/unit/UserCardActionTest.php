<?php

namespace tests\codeception\unit;

use humhub\components\View;
use humhub\components\VueExtensions;
use humhub\libs\BasePermission;
use humhub\modules\mail\assets\MailVueAsset;
use humhub\modules\mail\permissions\StartConversation;
use humhub\modules\user\widgets\PeopleBrowser;
use tests\codeception\_support\HumHubDbTestCase;
use Yii;

/**
 * The "Send message" action of the user cards is registered on every page with user cards
 * (`VueExtensions::USER_CARD`), for a viewer who may start conversations only.
 *
 * @since 3.5.0
 */
class UserCardActionTest extends HumHubDbTestCase
{
    protected $fixtureConfig = ['default'];

    public function testActionIsRegisteredWithUserCards()
    {
        $this->becomeUser('User1');
        $view = new View();

        VueExtensions::register($view, VueExtensions::USER_CARD);

        $this->assertArrayHasKey(MailVueAsset::class, $view->assetBundles);
    }

    public function testActionIsRegisteredWithTheDirectory()
    {
        $this->becomeUser('User1');
        Yii::$app->view->assetBundles = [];

        PeopleBrowser::widget();

        $this->assertArrayHasKey(MailVueAsset::class, Yii::$app->view->assetBundles);
    }

    public function testActionIsNotRegisteredWithOtherAreas()
    {
        $this->becomeUser('User1');
        $view = new View();

        VueExtensions::register($view, VueExtensions::SPACE_CARD);

        $this->assertArrayNotHasKey(MailVueAsset::class, $view->assetBundles);
    }

    public function testActionIsNotRegisteredWithoutPermissionToStartConversations()
    {
        $user = $this->becomeUser('User1');
        foreach ($user->groups as $group) {
            Yii::$app->user->permissionManager->setGroupState($group->id, new StartConversation(), BasePermission::STATE_DENY);
        }
        Yii::$app->user->permissionManager->clear();
        $view = new View();

        VueExtensions::register($view, VueExtensions::USER_CARD);

        $this->assertArrayNotHasKey(MailVueAsset::class, $view->assetBundles);
    }
}
