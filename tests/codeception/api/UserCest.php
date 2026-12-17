<?php

namespace mail\api;

use humhub\libs\BasePermission;
use humhub\modules\content\models\ContentContainerBlockedUsers;
use humhub\modules\mail\permissions\SendMail;
use humhub\modules\user\models\User;
use mail\ApiTester;
use tests\codeception\_support\HumHubApiTestCest;

class UserCest extends HumHubApiTestCest
{
    public function testListByConversationId(ApiTester $I)
    {
        if (!$this->isRestModuleEnabled()) {
            return;
        }

        $I->wantTo('see recipients of the conversation by id');
        $I->amAdmin();
        $I->sendGet('mail/3/users');
        $I->seeUserDefinitions(['Admin', 'User1', 'User2']);
    }

    public function testAddRecipient(ApiTester $I)
    {
        if (!$this->isRestModuleEnabled()) {
            return;
        }

        $I->wantTo('add recipient to the conversation');
        $I->amUser2();
        $I->sendPost('mail/3/user/4');
        $I->seeUserDefinitions(['Admin', 'User1', 'User2', 'User3']);

        $I->sendPost('mail/3/user/4');
        $I->seeBadResponseContainsJson(['message' => 'User is already a participant of the conversation.']);
    }

    public function testAddRecipientWhoDoesNotReceiveMessages(ApiTester $I)
    {
        if (!$this->isRestModuleEnabled()) {
            return;
        }

        $I->wantTo('not add a recipient who does not receive private messages from me');
        User::findOne(['id' => 4])->getPermissionManager()
            ->setGroupState(User::USERGROUP_USER, SendMail::class, BasePermission::STATE_DENY);

        $I->amUser2();
        $I->sendPost('mail/3/user/4');
        $I->seeForbiddenResponseContainsJson(['message' => 'You are not allowed to send messages to this user.']);
        $I->sendGet('mail/3/users');
        $I->seeUserDefinitions(['Admin', 'User1', 'User2']);
    }

    public function testAddRecipientWhoBlockedMe(ApiTester $I)
    {
        if (!$this->isRestModuleEnabled()) {
            return;
        }

        $I->wantTo('not add a recipient who blocked me');
        $user2 = User::findOne(['id' => 3]);
        $user3 = User::findOne(['id' => 4]);
        ContentContainerBlockedUsers::updateByContainer($user3, [$user2->guid]);

        try {
            $I->amUser2();
            $I->sendPost('mail/3/user/4');
            $I->seeForbiddenResponseContainsJson(['message' => 'You are not allowed to send messages to this user.']);
        } finally {
            // The block list is no fixture
            $user2->unblockForUser($user3);
        }
    }

    public function testAdminAddsRecipientWhoDoesNotReceiveMessages(ApiTester $I)
    {
        if (!$this->isRestModuleEnabled()) {
            return;
        }

        $I->wantTo('add a recipient who does not receive private messages, as an administrator');
        User::findOne(['id' => 4])->getPermissionManager()
            ->setGroupState(User::USERGROUP_USER, SendMail::class, BasePermission::STATE_DENY);

        $I->amAdmin();
        $I->sendPost('mail/3/user/4');
        $I->seeUserDefinitions(['Admin', 'User1', 'User2', 'User3']);
    }

    public function testRemoveRecipient(ApiTester $I)
    {
        if (!$this->isRestModuleEnabled()) {
            return;
        }

        $I->wantTo('remove a recipient from my conversation');
        $I->amAdmin();
        $I->sendDelete('mail/3/user/2');
        $I->seeUserDefinitions(['Admin', 'User2']);

        $I->sendDelete('mail/3/user/2');
        $I->seeBadResponseContainsJson(['message' => 'User is not a participant of the conversation.']);
    }

    public function testCannotRemoveRecipientFromConversationOfOthers(ApiTester $I)
    {
        if (!$this->isRestModuleEnabled()) {
            return;
        }

        $I->wantTo('not remove another recipient from a conversation started by someone else');
        $I->amUser2();
        $I->sendDelete('mail/3/user/2');
        $I->seeForbiddenResponseContainsJson(['message' => 'You cannot remove other participants from the conversation.']);

        $I->sendGet('mail/3/users');
        $I->seeUserDefinitions(['Admin', 'User1', 'User2']);
    }

    public function testLeaveConversation(ApiTester $I)
    {
        if (!$this->isRestModuleEnabled()) {
            return;
        }

        $I->wantTo('leave a conversation started by someone else');
        $I->amUser2();
        $I->sendDelete('mail/3/user/3');
        $I->seeUserDefinitions(['Admin', 'User1']);
    }
}
