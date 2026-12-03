Changelog
=========

2.0.0 (Unreleased)
------------------
- Chg: Requires HumHub 1.20
- Enh: "My groups" has the page header of the HumHub 1.20 account section; the groups are HumHub 1.20 entity cards (requires humhub/humhub#8833) with their member count, in two lists ("Groups of which I am a member", "Others groups I can join") loaded from the new endpoint `api/v2/group-membership/group`
- Chg: Joining ("Join") and leaving (the "Member" button) a group confirm in a dialog and are done in place through `PUT` / `DELETE api/v2/group-membership/group/<id>/membership` (no page reload), with a confirmation message; the former `user/add-membership` and `user/cancel-membership` actions are removed
- Enh: The module configuration page is a content card
- Fix: The placeholder cards of "My groups" while the groups load have no cover, like the group cards; the page registers its cards with the HumHub 1.20 `VueExtensions::register()`

1.4.1 (December 1, 2026)
------------------------
- Fix: Joining or leaving a group could be triggered by a link (now requires a POST request)
- Fix: Reviewed French, German, Spanish, Portuguese, Brazilian Portuguese, Italian and Dutch translations (wrong meanings, HumHub terminology, consistent wording and form of address); Traditional Chinese is now actually in Traditional Chinese and Norwegian Nynorsk in Nynorsk (they were copies of Simplified Chinese and Bokmål)

1.4.0 (July 16, 2026)
------------------
- Fix: Compatibility with HumHub 1.19

1.3.0 (September 2, 2025)
--------------------
- Chg: Repository URL from https://github.com/cuzy-app/humhub-modules-group-membership to https://github.com/cuzy-app/group-membership
- Enh: Use CSS variables to allow compatibility with Dark Mode (see [#7134](https://github.com/humhub/humhub/issues/7143))
- Enh: Add GitHub HumHub PHP workflows (tests & CS fixer)
- Enh: Migration to Bootstrap 5 for HumHub 1.18

1.2.2 (Feb 29, 2024)
--------------------
- Enh: Added config page (for admins)
- Enh: New logo

1.2.1 (June 26, 2022)
--------------------
- Enh: Added the event `groupMembershipViewAfterMyGroups` in the view page. Can be triggered with another module.

1.2 (September 1, 2021)
--------------------
- Enh: More explicit permission title and description
- Enh: Better presentation (card) of the users groups (in the account settings)
- Enh: Code enhancements in the Group model (in case of use of the methods with the $user parameter)

1.1 (June 14, 2021)
--------------------
- Enh: As directory module has been disabled in HumHub 1.9, self managing groups is now in the user's account settings
- Chg: HumHub min. version increased to 1.8

1.0.4 (December, 16, 2020)
--------------------
- Fix #1: Permission issue: Exclude Admin group (thanks @ArchBlood)

1.0.3 (December, 5, 2020)
--------------------
- Fix: Now works also when pretty URL are not not enabled (https://docs.humhub.org/docs/admin/installation/#pretty-urls)

1.0.2 (November, 29, 2020)
--------------------
- Fix: Now works also when not connected (user is guest)

1.0.1 (November, 02, 2020)
--------------------
- Fix: Permission check before adding or removing membership (thank @luke)

1.0 (November, 01, 2020)
--------------------
- Enh: First release
