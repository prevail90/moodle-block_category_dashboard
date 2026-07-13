# block_category_dashboard

Small Moodle 5.x block that shows direct buttons to course category listing pages using `/course/index.php?categoryid=ID`.

Installation
- Copy the contents of this repository into your Moodle `blocks/category_dashboard` directory.
- Visit `Site administration -> Notifications` to install the plugin.

Configuration
- The block appears as `Master Driver Unit Manager`.
- The user's category buttons come from Moodle role assignments, not from a custom profile field.
- The Course Templates button comes from a site-wide setting, not from guessing a category name.
- Custom URL buttons come from the site-wide custom button links setting.
- Configure these values at `Site administration -> Plugins -> Blocks -> Master Driver Unit Manager`:
  - `Master Driver role shortname`: role shortname used to find each user's category buttons. The default is `masterdriver`.
  - `Course Templates category ID`: category ID used for the Course Templates button. Leave empty or `0` to hide this button.
  - `Custom button links`: one button per line. Use `Button text|https://example.com` for a custom label, or enter only a URL to use the default label.

Behavior
- Displays one button for each course category where the user has the configured Master Driver role assigned directly at the category context.
- Does not create a role-based category button for the configured Course Templates category, even if the user also has the Master Driver role there.
- Only displays buttons for categories that exist.
- Displays configured custom URL buttons after the role-based and Course Templates buttons.
- Buttons use Bootstrap/Moodle classes: `btn btn-primary`.
