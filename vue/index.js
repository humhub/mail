/**
 * The entry of this module's Vue bundle (used verbatim by the core's `vue.build.mjs` instead of
 * the generated one): the "Send message" action on the core's user cards (`UserCard`),
 * the entry `mail` of their extension slot `user.card-actions` (see "Card actions" in the core's
 * docs/develop/ui-js-vuejs-extensions.md).
 */
import { register, registerSlotComponent } from '@humhub/vue';
import MailUserCardAction from './components/MailUserCardAction.vue';

register('MailUserCardAction', MailUserCardAction);
registerSlotComponent('user.card-actions', 'MailUserCardAction', { id: 'mail', sortOrder: 300 });
