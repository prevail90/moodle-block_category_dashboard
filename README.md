# block_category_dashboard

Small Moodle 5.x block that shows direct buttons to course category listing pages using `/course/index.php?categoryid=ID`.

Installation
- Copy the contents of this repository into your Moodle `blocks/category_dashboard` directory.
- Visit `Site administration -> Notifications` to install the plugin.

Configuration
- The block appears as `My Category Buttons`.
- The user's category buttons come from Moodle role assignments, not from a custom profile field.
- The Course Templates button comes from a site-wide setting, not from guessing a category name.
- Configure both values at `Site administration -> Plugins -> Blocks -> My Category Buttons`:
  - `Master Driver role shortname`: role shortname used to find each user's category buttons. The default is `masterdriver`.
  - `Course Templates category ID`: category ID used for the Course Templates button. Leave empty or `0` to hide this button.

Behavior
- Displays one button for each course category where the user has the configured Master Driver role assigned directly at the category context.
- Does not create a role-based category button for the configured Course Templates category, even if the user also has the Master Driver role there.
- Only displays buttons for categories that exist.
- Buttons use Bootstrap/Moodle classes: `btn btn-primary`.
