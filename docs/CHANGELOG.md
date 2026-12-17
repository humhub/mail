Changelog
=========

3.5.0 (Unreleased)
------------------
- Fix: REST API: only the creator of a conversation can remove other participants, as the web interface lets participants only leave; leaving returns the remaining participants instead of an error
- Fix: The messages icon in the top bar names its unread count for screen readers ("Conversations, 3 unread"), and the badge is hidden from them (humhub/humhub#8947)
- Chg: Vue bundle rebuilt for the ES module runtime of the core 1.20, with its manifest (humhub/humhub#8878)
- Fix: With the file rows of the core 1.20 a reply waits until its files are uploaded and clears the rows after it, so the next reply no longer shows the files sent before; uploads show their progress in the rows instead of a separate bar (humhub/humhub#8793)
- Fix: The reply buttons stay in the message field instead of covering the remove button of the attached files' rows
- Fix: The author names of a conversation keep their colour's hue at a lightness readable in each colour mode and in high contrast (some read only 1.7:1)
- Fix: The inbox filter's fields have a name for screen readers (WAVE "Missing form label", humhub/humhub@b2aef7c2a1)
- Fix #539: A new message in a conversation open in a background tab or minimized window is only marked seen once the page is visible again, so its mail is no longer skipped
- Enh: Cards instead of Bootstrap 3 panels, sizes in rem and the text styles of the core 1.20 (humhub/humhub#8777)
- Fix: The plus button for a new conversation has a name for screen readers and a tooltip
- Enh: The conversation list, a conversation and the messages dropdown scroll natively instead of with jQuery NiceScroll, which the core removes in 1.20
- Fix: The messages icon in the top bar has a name, and the conversation settings toggle is a button reachable by keyboard (humhub/humhub#8721)
- Enh: The keyboard focus ring of the core instead of own rings on the edit button and the conversation list (humhub/humhub#8719)
- Fix: Compatibility with the core's People browser, which replaced the People directory (humhub/humhub#8637)
- Enh: The time of an unread conversation in the readable shade of the info colour (humhub/humhub#8715)
- Enh: Dark mode: hard-coded greys and light backgrounds became colour tokens of the core (humhub/humhub#8710)
- Enh: Colour tokens of the core 1.20 instead of the deprecated ones (humhub/humhub#8707)
- Fix: The mobile arrow offset of the messages dropdown no longer moves the arrow of other dropdowns (humhub/humhub#8699)
- Enh: Compatibility with HumHub 1.20
- Enh: Use Tabler icon names and markup instead of Font Awesome (humhub/humhub#8504)
- Enh: Use the core classes that replaced the removed `ui` module (`Icon`, `MenuLink`, filter and picker widgets)
- Enh: Add a "Send message" action to the cards of the People directory (humhub/humhub#8525)
- Enh: Adapt to the rebuilt core notification system (humhub/humhub#8576): the notification categories "Message" and "Conversation" are replaced by one "Messenger" category, switched on or off per channel; users' settings of the former "Conversation" category are reset to the defaults; under the core's privacy mode "Hide content" mails and push name the sender without the conversation title or message ("Anna sent you a new message.")
- Enh: Send the mail and push of a new message through the core notification channels (humhub/humhub#8576): a new conversation (or being added to one) dispatches `ConversationNotification` with high priority, a further message `MailNotification` with normal priority, so a burst of messages is collected into one mail ("Anna sent you 3 messages in …")
- Enh: Opening, replying to or leaving a conversation (also through the REST API) marks its notifications seen, so their pending mail and push are no longer sent; read messages no longer count into the grouped mail
- Enh: Adding a participant through the REST API notifies them like adding one in the messenger
- Chg: Removed `MessageNotification` and the module's own "New message" mail views; existing participants are no longer mailed when someone joins a conversation
- Enh: Compatibility with the core picker that replaces Select2 (humhub/humhub#8677)
- Enh: The "Send message" action is on every user card of the core, not only in the People browser (`VueExtensions::USER_CARD`, humhub/humhub#8833)

3.4.8 (December 17, 2026)
-------------------------
- Fix: The tag filter of the inbox only shows the user's own tags

3.4.7 (December 17, 2026)
-------------------------
- Fix #531: Endless loading requests in a conversation without message entries (e.g. only "joined"/"left" entries left)
- Fix: Adding a participant to a conversation (REST API, web form) checks the private message permission and blocking as starting one does

3.4.6 (October 4, 2026)
-----------------------
- Enh #503: Make inbox conversations focusable and openable via keyboard
- Fix #529: "Manage Tags" page failed with a `TypeError` when the user had at least one conversation tag (since 3.4.2)
- Fix: Refined model validation rules

3.4.5 (September 8, 2026)
-------------------------
- Enh #510: Deny access to the Messenger while an admin impersonates a user, since conversations are private content — requires core 1.19 and can be disabled with the core `\humhub\modules\user\components\Impersonation::$allowPrivateContentAccess` option (humhub/humhub#8372)

3.4.4 (July 31, 2026)
---------------------
- Fix #509: "Write a message" too low on Android Chrome based browsers

3.4.3 (July 21, 2026)
---------------------
- Enh #506: Add the number of unseen conversation messages to the push notification badge count (requires `fcm-push` 2.2.9+)
- Enh #507: Trigger the new core `UnreadCountChangedEvent` when a conversation is marked as seen/unread or replied to, so the push notification badge count is refreshed (requires `fcm-push` 2.2.9+)

3.4.2 (July 8, 2026)
--------------------
- Fix #499: Update user image
- Enh #500: Add aria-label attribute for icon-only buttons

3.4.1 (June 22, 2026)
---------------------
- Fix #498: Fix use of removed module property `isActivated`

3.4.0 (June 5, 2026)
--------------------
- Enh #483: Update for HumHub 1.19

3.3.14 (October 4, 2026)
------------------------
- Fix: Refined model validation rules

3.3.13 (September 8, 2026)
--------------------------
- Fix #512: Validate `from` pagination cursor to prevent unbounded conversation loading
- Fix #514: Optimize pin icon rendering on the inbox message list
- Fix #515: Reduce database queries in the inbox list, conversation loading, reply action and unread count polling
- Fix #519: Make the "Edit message" button accessible via keyboard
- Fix #524: Handle empty profile first and last name in the inbox message preview
- Enh: Automated code refactoring for HumHub 1.18.1 using Rector

3.3.12 (July 16, 2026)
----------------------
- Fix #504: Message entries overflow horizontally on iOS Safari

3.3.11 (July 8, 2026)
---------------------
- Enh #493: Don't open keyboard by default on mobile devices
- Enh #416: Possibility to edit the conversation subject

3.3.10 (March 25, 2026)
-----------------------
- Fix #488: Fix fullscreen toolbar
- fix #489: Fix dropdown text overflow
- fix #490: Fix loading of more older messages

3.3.9 (March 5, 2026)
---------------------

> This release also fixes a [security](https://github.com/humhub/mail/security/advisories/GHSA-hx69-px7q-rf37) issue.

- Enh #68: Make "subject" optional
- Fix #485: Compatibility with HumHub 1.18.1
- Fix #487: Encode user name

3.3.8 (January 15, 2026)
-----------------------
- Fix #478: Compatibility with HumHub 1.18-beta.6

3.3.7 (January 8, 2026)
-----------------------
- Fix #478: Compatibility with HumHub 1.18-beta.6

3.3.6 (December 23, 2025)
-------------------------
- Enh #460: Improved Module Test GitHub Actions
- Enh #461: Implemented `module-coding-standards`
- Fix #464: Conversation scroll down button truncated
- Enh #464: Conversation entry buttons visible on hovering the entry by CSS instead of JS
- Fix #465: Extra right scrollbar
- Enh #466: Convert swagger docs to OpenAPI 3.0
- Fix #469: In mail notifications, use core button for "Reply now", to allow auto-contrast
- Fix #470: Email inline style from Sass variables, e.g. when overwriting `$mail-font-family` in the Custom SCSS field
- Fix #404: Fix wrong user message records

3.3.5 (September 30, 2025)
--------------------------
- Enh #406: Change conversation height calculation from Javascript to CSS
- Fix #406: Buttons vertical alignment in richtext editor toolbar
- Chg #406: On mobile, display the buttons under the richtext field to save space
- Fix #406: Use npm instead of bower for Bootstrap Saas
- Chg #406: Reduce conversation title font size to fit longer titles
- Enh #406: On mobile, reduce the conversation header size
- Enh #406: When writing a message, devide the screen space equally between conversation and editor

3.3.4 (August 29, 2025)
-----------------------
- Fix #393: Update module resources path
- Fix #400: Fixed missing `not saved` warning

3.3.3 (August 23, 2025)
-----------------------
- Fix #453: Filter toggle link color
- Fix: Migration to Bootstrap 5 for templates
- Fix #455: Send button inside upload-buttons class

3.3.2 (July 27, 2025)
---------------------
- Fix #452: Refresh issue after sending a message

3.3.1 (July 27, 2025)
---------------------
- Fix #451: Chat Bubble Misalignment & Filter font size
- Fix #450: Send Message from User Profile
- Enh #435: Rename Mailer settings keys

3.3.0 (July 26, 2025)
---------------------
- Enh #447: Migration to Bootstrap 5 for HumHub 1.18

3.2.4 (Unreleased)
------------------
- Fix #436: Fix Push notification language to be language of the sender
- Enh #439: Don't update a conversation when someone leaves
- Fix #440: Fix button "Send message" position in profile header

3.2.3 (March 5, 2025)
---------------------
- Enh #411: Standardization of Modal Button Positions
- Enh #363: Deny access for files from message where current user is not participant
- Fix #412: Fix active message after mark unread
- Fix #15: When replying to a message, the conversation is marked as unread
- Enh #417: Replace theme variables with CSS variables
- Enh #418: Update Active Form for Bootstrap 5
- Enh #422: Changed deprecated `DOMSubtreeModified` to `MutationObserver`
- Fix #423: Fix rendering of attached files on new reply by PushService
- Enh #424: Allow sending a message with attached files only, such as an image
- Enh #426: Reduce translation message categories
- Fix #428: Fixed observer missing parameter
- Fix #434: Add `cursor: pointer;` to `#conversation-settings-button`

3.2.2 (July 9, 2024)
--------------------
- Enh #382: Implement provider for meta searching
- Fix #389: Fix notification about participant joining
- Fix #396: Don't override global styles
- Enh #397: Use PHP CS Fixer
- Fix #402: Fix undefined function to load a message

3.2.1 (April 15, 2024)
----------------------
- Enh #370: Remove message entries on disable module
- Fix #385: Fix undefined conversation view

3.2.0 (January 29, 2024)
------------------------
- Enh #377: New features: Unread & Pinned
- Fix #369: Misplaced Online dot

3.1.2 (January 22, 2024)
------------------------
- Enh #353: Tests for `next` version
- Fix #354: Don't display date badge twice after update a message
- Fix #356: Fix visibility of the method `Controller::getAccessRules()`
- Fix #358: Fix sending email notification to deleted users
- Fix #361: Encoding issue
- Enh #364: Confirm before leaving a filled message form
- Enh #367: Allow message title and body be provided by `GET` request for new messages
- Enh #368: Add push notifications when FCM Push Module is active
- Fix #371: Don't send notification to deactivated user
- Fix #373: Display full name only when it is configured in general settings
- Fix #339: Remove deprecated class `humhub\widgets\MarkdownView`

3.1.1  (September 19, 2023)
---------------------------
- Fix #351: Fix a deleted user in state badge

3.1.0  (September 16, 2023)
---------------------------
- Fix #348: Remove new lines in notificationInbox view
- Fix #349: Assets now extending `humhub\components\assets\AssetBundle` instead of `yii\web\AssetBundle`
- Enh #324: Possibility to attach files to a message entry
- Enh #325: Display who is currently online

3.0.2  (August 17, 2023)
-------------------------
- Fix #345: Fix last entry with missed user

3.0.1  (August 10, 2023)
-------------------------
- Fix #343: Fix error after deleting a user from system

3.0.0  (July 26, 2023)
----------------------
- Fix #312: Visibility of scroll down button
- Fix #313: Display state(joined/left) messages in inbox
- Fix #322: Fix color of hover or active sub headline
- Fix #335: Remove new lines in notificationInbox view

3.0.0-beta.1  (March 13, 2023)
------------------------------
- Enh #283: Design Optimizations, Renamed to "Messenger"
- Fix #252: Wrong user guid in Live Notification
- Fix #251: Edit message
- Fix #283: Add markdown-render class to Markdown text for Translator module to work
- Fix #272: Exclude invisible users from recipients
- Fix #280: Update styles of message block
- Enh #274: Browser Tab Indicator on New Unread Message

2.1.0  (December 7, 2021)
-------------------------
- Enh #564: Restrict messaging for blocked users
- Enh #232: Render images in email notifications
- Fix #224: Fix preview message in sidebar
- Fix #231: CLI error when no REST module is installed
- Fix #230: Fix notifications of new Conversation vs Message entry
- Fix #240: Fix apostrophe encode in mail

2.0.7  (April 8, 2021)
----------------------
- Fix #221: Fix call of console commands when REST API module doesn't exist

2.0.6  (April 8, 2021)
----------------------
- Enh: Use controller config for not intercepted actions
- Enh #217: RESTFul API Module Support

2.0.5 - January 21, 2021
------------------------
- Fix: Check SendMail permission on action (Special thanks to @jrckmcsb for the security audit)

2.0.4 - November 05, 2020
-----------------------
- Fix: Error thorwn if no lastEntry of conversation could be found
- Fix: Script error logged in case conversation message list not found

2.0.3 - November 05, 2020
-----------------------
- Fix #203: User deletion does not delete conversations created by this user
- Enh: Added integrity check for invalid user ids

2.0.2 - November 02, 2020
-----------------------
- Fix: Removed asset forceCopy

2.0.1 - November 02, 2020
-----------------------
- Fix #201: Error thrown after update due to update process race condition
- Fix #202: Editor overlaps messages
- Enh: Updated translations
- Fix #194: Message entry can not be deleted
- Fix #163: Mail notification link not working if pjax is disabled

2.0.0 - October 27, 2020
-----------------------
- Fix #199 Block code overflows message entry
- Fix #198 Conversation view not scrolling down completely
- Fix: Use of ResizeObserver for detecting richtext size changes
- Fix: Richtext resize delay
- Fix #200: Mobile scrolling broken

2.0.0-beta.2 - September 11, 2020
-----------------------
- Enh: Added fail safe drop table

2.0.0-beta.1 - September 11, 2020
-----------------------
- Enh: Use of infinite scrolling for inbox and conversation view
- Enh: Added user message tags
- Enh: Added inbox filter
- Enh: Added max amount of displayed user images
- Enh: Added message dropdown menu
- Enh: Reworked inbox and conversation view
- Enh: Merge message sequence of a user (currently only on reload)
- Enh: Use of splitted and minified assets
- Enh: Enhanced mobile view
- Chng: Update min HumHub version to v1.6.3
- Chng: Major refactoring
- Enh: Enable default permissions
- Enh: Support RESTful API module

1.0.15 - March 28, 2020
-----------------------
- Fix #173: New message creation notification fails

1.0.14 - March 17, 2020
-----------------------
- Chg: Internal change in message creation order
- Enh: Updated translations

1.0.13 - February 12, 2020
-----------------------
- Fix: Max. conversation check not disabled
- Enh: Updated translations

1.0.12 - October 16, 2019
-----------------------
- Enh: 1.4 nonce compatibility

1.0.11 - June 15, 2019
-----------------------
- Enh: Updated translations
- Enh: Improved docs

1.0.10 - March 27, 2019
-----------------------
- Fix: #155 Mail duplication in Mail Dropdown after repeated clicks

1.0.9 - March 14, 2019
-----------------------
- Enh: Use of `Richtext::preview` instead of `MarkdownPreview`

1.0.7 - March 11, 2019
-----------------------
- Enh: Added new conversation restrictions

1.0.6 - November 16, 2018
-----------------------
- Fix: #131 wrong norwegain translation
- Fix: #79 Sender langauge used for e-mail notification instead of receiver language
- Fix: #147 Send message button in profile missing margin

1.0.5 - November 2, 2018
-----------------------
- Enh: Updated translations
- Enh: Added font less option in e-mail templates (@rekollekt)

1.0.4 - October 5, 2018
-----------------------
- Fix: IE11 compatibility issue

1.0.3 - October 4, 2018
-----------------------
- Fix: #147 Message button size on profile

1.0.2 - September 27, 2018
-----------------------
- Fix: Files are not attached to MessageEntry

1.0.1 - September 26, 2018
-----------------------
- Fix: Message preview encoding issue

1.0.0 - September 26, 2018
-----------------------
- Enh: Live updates
- Enh: Ajaxify conversation view
- Enh: Added conversation user list to mail overview
- Chng: Major refactoring

0.9.14 - July 2, 2018
-----------------------
- Fix: PHP 7.2 compatibility issues

0.9.13 - June 13, 2018
----------------------
- Enh: Added option to hide main navigation "Message" entry

0.9.9 - May 16, 2018
----------------------
- Enh: Added global `StartConversation` permission

0.9.8 - October 4, 2017
----------------------
- Fix: #132, #129 Added Conversation and Message Notification Categories
