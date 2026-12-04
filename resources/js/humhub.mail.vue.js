/*!
 * AUTO-GENERATED FILE — do not edit.
 * Compiled from mail/vue/ via `grunt build-vue --module=mail`.
 * See docs/develop/ui-js-vuejs.md
 */
(function(vue$1, vue) {
  "use strict";
  const _export_sfc = (sfc, props) => {
    const target = sfc.__vccOpts || sfc;
    for (const [key, val] of props) {
      target[key] = val;
    }
    return target;
  };
  let store = null;
  const recipientStates = () => {
    store ?? (store = vue$1.createStateStore({
      fetch: (ids) => vue$1.client.get(vue$1.apiUrl("mail/recipient-states", { ids: ids.join(",") })).then((response) => response && response.results || {})
    }));
    return store;
  };
  const _sfc_main = {
    name: "MailUserCardAction",
    i18nCategories: ["MailModule.base"],
    // The whole slot context is spread onto the component; what it does not use must not become
    // attributes of the button.
    inheritAttrs: false,
    props: {
      user: { type: Object, required: true }
    },
    computed: {
      state() {
        return recipientStates().get(this.user.id) || null;
      },
      label() {
        return vue$1.i18n.t("MailModule.base", "Send message");
      }
    },
    watch: {
      "user.id"(id, previous) {
        recipientStates().release(previous);
        recipientStates().load(id);
      }
    },
    created() {
      recipientStates().load(this.user.id);
    },
    unmounted() {
      recipientStates().release(this.user.id);
    },
    methods: {
      compose() {
        vue$1.modal.load(this.state.url);
      }
    }
  };
  const _hoisted_1 = ["title", "aria-label"];
  function _sfc_render(_ctx, _cache, $props, $setup, $data, $options) {
    return $options.state && $options.state.canMessage && $options.state.url ? (vue.openBlock(), vue.createElementBlock("button", {
      key: 0,
      type: "button",
      class: "btn btn-light entity-card-action entity-card-action-icon",
      title: $options.label,
      "aria-label": $options.label,
      onClick: _cache[0] || (_cache[0] = (...args) => $options.compose && $options.compose(...args))
    }, [..._cache[1] || (_cache[1] = [
      vue.createElementVNode(
        "i",
        {
          class: "ti ti-mail",
          "aria-hidden": "true"
        },
        null,
        -1
        /* CACHED */
      )
    ])], 8, _hoisted_1)) : vue.createCommentVNode("v-if", true);
  }
  const MailUserCardAction = /* @__PURE__ */ _export_sfc(_sfc_main, [["render", _sfc_render]]);
  vue$1.register("MailUserCardAction", MailUserCardAction);
  vue$1.registerSlotComponent("user.card-actions", "MailUserCardAction", { id: "mail", sortOrder: 300 });
})(humhub.modules.vue, Vue);
//# sourceMappingURL=humhub.mail.vue.js.map
