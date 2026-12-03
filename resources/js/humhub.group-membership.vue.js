/*!
 * AUTO-GENERATED FILE — do not edit.
 * Compiled from group-membership/vue/ via `grunt build-vue --module=group-membership`.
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
  const _sfc_main = {
    name: "GroupMembershipGroups",
    // `EntityBrowser`, `EntityCard` and `EntityCardSkeleton` are core components, resolved through the global registry
    props: {
      url: { type: String, required: true },
      labels: { type: Object, required: true }
    },
    data() {
      return { busy: null };
    },
    computed: {
      lists() {
        return [
          { membership: "member", title: this.labels.member, empty: this.labels.noGroup },
          { membership: "joinable", title: this.labels.joinable, empty: this.labels.noJoinable }
        ];
      }
    },
    methods: {
      listUrl(membership) {
        return this.url + (this.url.includes("?") ? "&" : "?") + "membership=" + membership;
      },
      format(text, name) {
        return String(text).replace("{name}", name);
      },
      membersLabel(count) {
        return String(count === 1 ? this.labels.oneMember : this.labels.members).replace("{count}", count);
      },
      join(item) {
        return vue$1.modal.confirm({
          body: this.escape(this.format(this.labels.confirmJoin, item.name)),
          confirmText: this.labels.join
        }).then((confirmed) => confirmed ? this.change(item, () => vue$1.client.put(this.membershipUrl(item)), this.labels.joined) : null);
      },
      leave(item) {
        return vue$1.modal.confirm({
          body: this.escape(this.format(this.labels.confirmLeave, item.name)),
          confirmText: this.labels.leave
        }).then((confirmed) => confirmed ? this.change(item, () => vue$1.client.del(this.membershipUrl(item)), this.labels.left) : null);
      },
      membershipUrl(item) {
        return vue$1.apiUrl("group-membership/group/" + item.id + "/membership");
      },
      escape(text) {
        const element = document.createElement("div");
        element.textContent = text;
        return element.innerHTML;
      },
      change(item, request, message) {
        if (this.busy !== null) {
          return Promise.resolve();
        }
        this.busy = item.id;
        return request().then(() => {
          vue$1.status("success", this.format(message, item.name));
          this.lists.forEach((list) => {
            var _a, _b;
            return (_b = (_a = this.$refs[list.membership]) == null ? void 0 : _a[0]) == null ? void 0 : _b.reload();
          });
        }).catch((error) => {
          var _a;
          vue$1.log.error(error);
          vue$1.status("error", ((_a = error == null ? void 0 : error.response) == null ? void 0 : _a.message) || (error == null ? void 0 : error.message) || String(error));
        }).finally(() => {
          this.busy = null;
        });
      }
    }
  };
  const _hoisted_1 = { class: "d-flex flex-column gap-3" };
  const _hoisted_2 = ["disabled", "onClick"];
  const _hoisted_3 = ["disabled", "title", "onClick"];
  const _hoisted_4 = {
    key: 2,
    type: "button",
    class: "btn btn-light entity-card-action",
    disabled: ""
  };
  function _sfc_render(_ctx, _cache, $props, $setup, $data, $options) {
    const _component_EntityCard = vue.resolveComponent("EntityCard");
    const _component_EntityCardSkeleton = vue.resolveComponent("EntityCardSkeleton");
    const _component_EntityBrowser = vue.resolveComponent("EntityBrowser");
    return vue.openBlock(), vue.createElementBlock("div", _hoisted_1, [
      (vue.openBlock(true), vue.createElementBlock(
        vue.Fragment,
        null,
        vue.renderList($options.lists, (list) => {
          return vue.openBlock(), vue.createBlock(_component_EntityBrowser, {
            key: list.membership,
            ref_for: true,
            ref: list.membership,
            url: $options.listUrl(list.membership),
            title: list.title,
            "title-tag": "h2",
            "sync-url": false,
            "skeleton-count": 3,
            "id-prefix": "group-membership-" + list.membership
          }, {
            card: vue.withCtx(({ item }) => [
              vue.createVNode(_component_EntityCard, {
                class: "group-membership-card",
                cover: "none",
                title: item.name,
                subtitle: $options.membersLabel(item.memberCount),
                text: item.description || null
              }, vue.createSlots({
                _: 2
                /* DYNAMIC */
              }, [
                item.canJoin || item.isMember ? {
                  name: "actions",
                  fn: vue.withCtx(() => [
                    item.canJoin ? (vue.openBlock(), vue.createElementBlock("button", {
                      key: 0,
                      type: "button",
                      class: "btn btn-primary entity-card-action",
                      disabled: $data.busy === item.id,
                      onClick: ($event) => $options.join(item)
                    }, vue.toDisplayString($props.labels.join), 9, _hoisted_2)) : item.canLeave ? (vue.openBlock(), vue.createElementBlock("button", {
                      key: 1,
                      type: "button",
                      class: "btn btn-light entity-card-action",
                      disabled: $data.busy === item.id,
                      title: $options.format($props.labels.confirmLeave, item.name),
                      onClick: ($event) => $options.leave(item)
                    }, vue.toDisplayString($props.labels.memberState), 9, _hoisted_3)) : (vue.openBlock(), vue.createElementBlock(
                      "button",
                      _hoisted_4,
                      vue.toDisplayString($props.labels.memberState),
                      1
                      /* TEXT */
                    ))
                  ]),
                  key: "0"
                } : void 0
              ]), 1032, ["title", "subtitle", "text"])
            ]),
            skeleton: vue.withCtx(() => [
              vue.createVNode(_component_EntityCardSkeleton, {
                cover: "none",
                icon: false
              })
            ]),
            empty: vue.withCtx(() => [
              vue.createTextVNode(
                vue.toDisplayString(list.empty),
                1
                /* TEXT */
              )
            ]),
            _: 2
            /* DYNAMIC */
          }, 1032, ["url", "title", "id-prefix"]);
        }),
        128
        /* KEYED_FRAGMENT */
      ))
    ]);
  }
  const C0 = /* @__PURE__ */ _export_sfc(_sfc_main, [["render", _sfc_render]]);
  vue$1.register("GroupMembershipGroups", C0);
})(humhub.modules.vue, Vue);
//# sourceMappingURL=humhub.group-membership.vue.js.map
