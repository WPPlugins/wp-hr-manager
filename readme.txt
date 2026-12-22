=== WP-HR Manager: The Human Resources Plugin for WordPress ===
Contributors: wphrmanager, blackandwhitedigital, freemius, prismitsystems
Tags: hr, human resources, employee management, leave management
Requires at least: 5.0
Tested up to: 7.2
Stable tag: 3.2.2
License: GPLv2
License URI: https://www.gnu.org/licenses/gpl-2.0.html
Donate link: https://www.paypal.com/cgi-bin/webscr?cmd=_s-xclick&hosted_button_id=GLKGN964GRZJW

Keep employee records, manage leave and give staff a self-service area, all on your own WordPress site. No per-employee fees.

= Credits =

This plugin uses [WP ERP] BY Tareq Hasan,Nizam Uddin,weDevs.

== Description ==

= A fresh start for WP-HR Manager =

We let support for WP-HR Manager slip, and we're sorry. That has changed. The plugin is under new development, with a new support desk, and we've started with a full security update.

If you already use WP-HR Manager, please update to version 3.2.2 as soon as you can.

We are also planning a complete redesign of how it looks and works. We will share news here when there is something to show.

= What it does =

WP-HR Manager adds an HR system to your WordPress site. It is made for small and medium-sized organisations that want staff records and leave in one place, without paying for each employee.

Your HR records are stored in your own site's database, so you choose where they are hosted. There is no limit on the number of employees.

= Employee records =

* Profiles with personal details, job information, reporting lines and notes
* Departments, job roles and company locations
* Performance reviews, comments and goals
* A log of changes to records

= Leave and holidays =

* Leave policies for holiday, sickness, unpaid leave and other types
* Requests that managers can approve or reject
* Days taken and days remaining for each employee
* Part-day leave as well as full days
* Public holidays and a leave calendar
* A "Who is out" panel on the HR dashboard

= Employee self-service =

* Staff can sign in to view their profile and request leave
* Pages on the front of your site for the staff list, profiles and dashboard, added with shortcodes

= Communication and access =

* Announcements to everyone or to chosen employees
* Email notifications with templates you can edit
* Three levels of access: administrator, HR manager and employee
* A setup wizard to get you started

= WP-HR Manager Pro =

The free plugin works on its own. The paid Pro version adds:

* Reports on headcount, age, gender, salary history and length of service
* Import and export of employee data as CSV files
* The option to send employees straight to their front-end profile when they log in
* Separate holiday calendars for different locations
* Control over whether HR managers or line managers are notified of leave and can approve it
* Archiving of old leave requests

Paid add-ons are also available for attendance, recruitment, documents, extra profile fields, SMS messages and data protection records. [See Pro and the add-ons](https://wphrmanager.com/shop/).

= Based on WP ERP =

This plugin is forked from https://wordpress.org/plugins/erp/ by Tareq Hasan,Nizam Uddin,weDevs.

= Privacy =

WP-HR Manager uses the Freemius service for licences, payments and optional usage information. When you activate the plugin you can choose to share information about your site with Freemius, or skip this step and use the free plugin without it. Buying or activating a paid licence sends the details needed to manage it. See the [Freemius privacy policy](https://freemius.com/privacy/) and [terms](https://freemius.com/terms/).

= Links =

* [User guides](https://wphrmanager.com/documentation/)
* [WP-HR Manager website](https://wphrmanager.com/)
* [Help translate this plugin](https://translate.wordpress.org/projects/wp-plugins/wp-hr-manager/)

== Installation ==

1. In your WordPress dashboard, go to Plugins > Add New and search for "WP-HR Manager".
2. Click Install Now, then Activate.
3. Follow the setup wizard to add your company details, departments and job roles.
4. Add your employees, then create your leave policies.

There is a step-by-step [getting started guide](https://wphrmanager.com/docs/wp-hr-manager/getting-started/).

== Frequently Asked Questions ==

= Is the plugin being maintained? =

Yes. The plugin is under new development, starting with the security update in version 3.2.1.

= Where can I get help? =

Start with the [user guides](https://wphrmanager.com/documentation/). For questions and bug reports about the free plugin, please use the support forum on this site. WordPress.org does not allow support for paid products in its forums, so Pro and add-on customers can get help from our new [support desk](https://bwtlsupport.com/).

= Is there a limit on the number of employees or managers? =

No.

= Can employees request less than a full day of leave? =

Yes. Leave can be booked by the hour, in 15-minute steps. Set your working hours for each location first.

= Can I import employees from a spreadsheet? =

Yes, with the Pro version, which imports and exports CSV files. In the free version, employees are added one at a time.

= Does it support WordPress multisite? =

No.

= Can I run it alongside WP ERP? =

No. The two plugins share some code and will cause an error if both are active.

= What happens to my data if I remove the plugin? =

By default your HR records stay in your database, so you do not lose them by accident. The user roles the plugin adds also stay.

There is a setting to delete the plugin's data. Please take a backup before using it. It deletes your HR records as soon as the plugin is deactivated, not only when it is removed.

== Screenshots ==

1. The setup wizard
2. An employee record
3. Employment status, pay, job role, work location and reporting line
4. Leave requests and balances
5. Notes on an employee record
6. Performance reviews, comments and goals
7. Setting an employee's access level
8. Leave policies for different locations and job roles
9. Announcements to all or selected employees

== Changelog ==

= 3.2.2 - December 2026 =
* Fixed: a leave request for several days with times set no longer stops with an error.
* Fixed: a leave request that runs from one leave year into the next no longer stops with an error. Each part is counted in its own year.
* Fixed: leave is now checked against the allowance for the leave year it falls in, including leave that starts in the first days of a new year.
* Your existing data and settings are not changed.

= 3.2.1 - 22 December 2026 =
* Security: stronger permission checks across employee records, leave, company settings and reports. We recommend that every site updates as soon as possible.
* Security: stricter checks on the information saved from employee profiles and on sorting in lists.
* Fixed: employees who save their own profile no longer lose the details that only HR can edit, such as employee number, location and work phone.
* Updated the bundled PDF library (FPDF) from 1.82 to 1.86, so it no longer clashes with other plugins that create PDFs.
* Tested with WordPress 7.2. Your existing data and settings are not changed.

= 3.1.1 - 11 February 2025 =
* Bug and security fix.
* Updated the Freemius SDK to version 2.11.0.

Earlier versions are listed in changelog.txt, included with the plugin.

== Upgrade Notice ==

= 3.2.2 =
Fixes errors when requesting leave with times on several days or across two leave years. Includes the 3.2.1 security fixes.

= 3.2.1 =
Security release. Please update as soon as possible.
