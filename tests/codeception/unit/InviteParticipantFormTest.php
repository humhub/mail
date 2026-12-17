<?php

namespace tests\codeception\unit;

use humhub\libs\BasePermission;
use humhub\modules\content\models\ContentContainerBlockedUsers;
use humhub\modules\mail\models\forms\InviteParticipantForm;
use humhub\modules\mail\models\Message;
use humhub\modules\mail\permissions\SendMail;
use humhub\modules\user\models\User;
use tests\codeception\_support\HumHubDbTestCase;

class InviteParticipantFormTest extends HumHubDbTestCase
{
    public function testRecipientWhoDoesNotReceiveMessages(): void
    {
        $user3 = User::findOne(['id' => 4]);

        $this->becomeUser('User2');
        $this->assertTrue($this->createForm($user3)->validate());

        $user3->getPermissionManager()->setGroupState(User::USERGROUP_USER, SendMail::class, BasePermission::STATE_DENY);
        $this->assertFalse($this->createForm($user3)->validate());

        // The administrator may, as when starting a conversation
        $this->becomeUser('Admin');
        $this->assertTrue($this->createForm($user3)->validate());
    }

    public function testRecipientWhoBlockedMe(): void
    {
        $user2 = User::findOne(['id' => 3]);
        $user3 = User::findOne(['id' => 4]);
        ContentContainerBlockedUsers::updateByContainer($user3, [$user2->guid]);

        try {
            $this->becomeUser('User2');
            $this->assertFalse($this->createForm($user3)->validate());

            // Other users are not affected
            $this->becomeUser('User1');
            $this->assertTrue($this->createForm($user3)->validate());
        } finally {
            // The block list is no fixture
            $user2->unblockForUser($user3);
        }
    }

    private function createForm(User $recipient): InviteParticipantForm
    {
        return new InviteParticipantForm(['message' => Message::findOne(['id' => 3]), 'recipients' => [$recipient->guid]]);
    }
}
