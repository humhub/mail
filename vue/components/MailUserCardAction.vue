<template>
    <button
        v-if="state && state.canMessage && state.url"
        type="button"
        class="btn btn-light entity-card-action entity-card-action-icon"
        :title="label"
        :aria-label="label"
        @click="compose"
    ><i class="ti ti-mail" aria-hidden="true"></i></button>
</template>

<script>
/**
 * The "Send message" action on the core's user cards (`UserCard`) — the mail module's entry
 * `mail` (sortOrder 300) of the extension slot `user.card-actions` (see `vue/index.js`): an
 * icon button opening the new-conversation form with the user preselected in the global modal.
 * The bundle is only on a page with user cards, for a viewer who may start conversations
 * (`Events::onVueExtensionsRegister()`).
 *
 * Whether the viewer may write to the user comes from `GET /api/v2/mail/recipient-states`, in
 * the page's store of the core's `createStateStore()`: the cards of one render ask together, at
 * most 100 users per request (`RecipientStateService::MAX_IDS`), and a state is kept while a card
 * shows the user. Nothing is rendered while the request is on its way, when it fails, or for a
 * user who does not accept messages from the viewer. The slot loads `MailModule.base` before the
 * action shows.
 *
 * @since 3.5.0
 */
import { apiUrl, client, createStateStore, i18n, modal } from '@humhub/vue';

// Created on first use: `@humhub/vue` is there once the page (or a test) has loaded the core.
let store = null;

const recipientStates = () => {
    store ??= createStateStore({
        fetch: (ids) => client.get(apiUrl('mail/recipient-states', { ids: ids.join(',') }))
            .then((response) => (response && response.results) || {}),
    });
    return store;
};

export default {
    name: 'MailUserCardAction',
    i18nCategories: ['MailModule.base'],
    // The whole slot context is spread onto the component; what it does not use must not become
    // attributes of the button.
    inheritAttrs: false,
    props: {
        user: { type: Object, required: true },
    },
    computed: {
        state() {
            return recipientStates().get(this.user.id) || null;
        },
        label() {
            return i18n.t('MailModule.base', 'Send message');
        },
    },
    watch: {
        'user.id'(id, previous) {
            recipientStates().release(previous);
            recipientStates().load(id);
        },
    },
    created() {
        recipientStates().load(this.user.id);
    },
    unmounted() {
        recipientStates().release(this.user.id);
    },
    methods: {
        compose() {
            modal.load(this.state.url);
        },
    },
};

// For the tests: forget what was loaded.
export const resetRecipientStates = () => {
    if (store) {
        store.reset();
        store = null;
    }
};
</script>
