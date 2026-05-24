# block_category_dashboard

Small Moodle 5.x block that shows direct buttons to course category listing pages using `/course/index.php?categoryid=ID`.

Installation
- Copy the contents of this repository into your Moodle `blocks/category_dashboard` directory.
- Visit `Site administration -> Notifications` to install the plugin.

Configuration
- The block appears as `My Category Buttons`.
- The user's personal category button comes from a custom user profile field. By default the plugin reads the profile field shortname `unitid`.
- The Course Templates button comes from a site-wide setting, not from guessing a category name.
- Configure both values at `Site administration -> Plugins -> Blocks -> My Category Buttons`:
  - `User category profile field`: custom profile field shortname that stores the user's category ID.
  - `Course Templates category ID`: category ID used for the Course Templates button. Leave empty or `0` to hide this button.

Behavior
- Only displays buttons for category IDs that exist.
- Buttons use Bootstrap/Moodle classes: `btn btn-primary`.
