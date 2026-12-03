<template>
    <div class="d-flex flex-column gap-3">
        <EntityBrowser
            v-for="list in lists"
            :key="list.membership"
            :ref="list.membership"
            :url="listUrl(list.membership)"
            :title="list.title"
            title-tag="h2"
            :sync-url="false"
            :skeleton-count="3"
            :id-prefix="'group-membership-' + list.membership"
        >
            <template #card="{ item }">
                <EntityCard
                    class="group-membership-card"
                    cover="none"
                    :title="item.name"
                    :subtitle="membersLabel(item.memberCount)"
                    :text="item.description || null"
                >
                    <template v-if="item.canJoin || item.isMember" #actions>
                        <button
                            v-if="item.canJoin"
                            type="button"
                            class="btn btn-primary entity-card-action"
                            :disabled="busy === item.id"
                            @click="join(item)"
                        >{{ labels.join }}</button>
                        <button
                            v-else-if="item.canLeave"
                            type="button"
                            class="btn btn-light entity-card-action"
                            :disabled="busy === item.id"
                            :title="format(labels.confirmLeave, item.name)"
                            @click="leave(item)"
                        >{{ labels.memberState }}</button>
                        <button
                            v-else
                            type="button"
                            class="btn btn-light entity-card-action"
                            disabled
                        >{{ labels.memberState }}</button>
                    </template>
                </EntityCard>
            </template>
            <template #skeleton>
                <EntityCardSkeleton cover="none" :icon="false" />
            </template>
            <template #empty>{{ list.empty }}</template>
        </EntityBrowser>
    </div>
</template>

<script>
import { apiUrl, client, log, modal, status } from '@humhub/vue';

/**
 * The groups of the "My Groups" page (`widgets\MyGroups`): two core `EntityBrowser`s fed by
 * `GET api/v2/group-membership/group` (`membership=member`, then `membership=joinable`), each group
 * a core `EntityCard` without cover — name, member count, description, and as action "Join" (the
 * groups the user may join) or "Member" (leaves the group, unless it is the user's only group).
 * Joining and leaving confirm, go through `PUT` / `DELETE api/v2/group-membership/group/<id>/membership`
 * and reload both lists, as the group moves from one to the other.
 */
export default {
    name: 'GroupMembershipGroups',
    // `EntityBrowser`, `EntityCard` and `EntityCardSkeleton` are core components, resolved through the global registry
    props: {
        url: { type: String, required: true },
        labels: { type: Object, required: true },
    },
    data() {
        return { busy: null };
    },
    computed: {
        lists() {
            return [
                { membership: 'member', title: this.labels.member, empty: this.labels.noGroup },
                { membership: 'joinable', title: this.labels.joinable, empty: this.labels.noJoinable },
            ];
        },
    },
    methods: {
        listUrl(membership) {
            return this.url + (this.url.includes('?') ? '&' : '?') + 'membership=' + membership;
        },
        format(text, name) {
            return String(text).replace('{name}', name);
        },
        membersLabel(count) {
            return String(count === 1 ? this.labels.oneMember : this.labels.members).replace('{count}', count);
        },
        join(item) {
            return modal.confirm({
                body: this.escape(this.format(this.labels.confirmJoin, item.name)),
                confirmText: this.labels.join,
            }).then((confirmed) => (confirmed ? this.change(item, () => client.put(this.membershipUrl(item)), this.labels.joined) : null));
        },
        leave(item) {
            return modal.confirm({
                body: this.escape(this.format(this.labels.confirmLeave, item.name)),
                confirmText: this.labels.leave,
            }).then((confirmed) => (confirmed ? this.change(item, () => client.del(this.membershipUrl(item)), this.labels.left) : null));
        },
        membershipUrl(item) {
            return apiUrl('group-membership/group/' + item.id + '/membership');
        },
        escape(text) {
            const element = document.createElement('div');
            element.textContent = text;
            return element.innerHTML;
        },
        change(item, request, message) {
            if (this.busy !== null) {
                return Promise.resolve();
            }
            this.busy = item.id;

            return request()
                .then(() => {
                    status('success', this.format(message, item.name));
                    this.lists.forEach((list) => this.$refs[list.membership]?.[0]?.reload());
                })
                .catch((error) => {
                    log.error(error);
                    status('error', error?.response?.message || error?.message || String(error));
                })
                .finally(() => {
                    this.busy = null;
                });
        },
    },
};
</script>
