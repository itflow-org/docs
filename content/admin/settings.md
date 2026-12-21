---
title: Settings
description: Where ITFlow is set up for everyone - your company details, its colour, language, currency and timezone, which parts of ITFlow are in use, and custom links.
where: Admin > Settings
access: Admins
---

> [!ACCESS]
> Everything under **Admin** is for admins - agents whose role has the **Admin** switch on. Your own preferences, such as dark mode and your signature, are under your name instead - see [Your account](/getting-started/account).

**Admin > Settings** shows every settings page at a glance, in the menu's order, each with how it's set now. **Tickets** has Ticket Statuses, SLAs and Email Rules as tabs beside its own settings, and **Billing** has Invoices and Billing, Quotes, Purchase Orders, Taxes and Payment Methods. Anything that needs looking at - such as card payments still in test mode - is at the top.

![The settings overview](adm-settings.webp "Settings: every settings page with how it's set now, and anything that needs a look at the top")

Don't know where something lives? Type in **Find a setting** - "late fee", "logo", "two-step", "timezone" - and pick it to go straight there. It finds the settings kept on their own admin pages too - business hours on SLAs, tax rules, cron alerts, the backup schedule, the default labor cost - and says where each is. The search in the top bar finds them as well.

Each settings page saves on its own. **Undo Changes** puts back what was there before you started.

## Your company

### Company details

Your company as it appears on invoices, quotes, statements, emails and the client portal: its **Company name** and **Tax ID**, address, **Phone** (with its country code), **Email**, **Website** and logos. The tax ID is under your address on invoices, quotes and statements whenever there's one - leave it empty to show none.

The page has three tabs: **Company** - your name, your own client record, your address and contact details - then [Branding](#branding) and [Localization](#localization). One **Save** keeps what you changed on any of them, and you come back to the tab you were on. A required field left empty on another tab opens that tab.

![Company details](adm-company.webp "Company details: the Company tab - your name, your own client record, your address and contact details, as clients see them")

The logos are at the top of the **Branding** tab - click a box to add or change one, a PNG or JPG. Until you add yours, ITFlow's own show in the boxes, the sidebar and on the sign-in page; what your clients get - invoices, quotes, emails and the client portal - has no logo until you add one. There are four:

- **Wide logo** - on invoices, quotes and statements, emails, the sign-in page, the client portal and the top of the sidebar.
- **Wide logo for dark backgrounds** - the same where the page is dark: the sidebar, which always is, the client portal and help center in dark mode, and invoices and quotes when you use dark mode. Without one, the wide logo shows there on a white tile, so dark lettering still shows.
- **Square logo** - the icon on browser tabs and bookmarks. Without one, it's ITFlow's paper plane.
- **Square logo for dark backgrounds** - the browser tab icon when the browser is set to dark.

Each is cropped to its shape - 4:1 for the wide ones, square for the square ones. A picture that isn't that shape starts fitted whole in the frame, with see-through room round it: zoom in and drag it to crop it, or click **Trim the Edges** to fill the frame with what's on the picture. A PNG keeps a see-through background; a JPG's room round it is white. To take one off, click it, click **Remove** - **Back to ITFlow's Logo** where ITFlow's comes back in its place - then **Save**. See [Change a picture](/getting-started/account#picture).

**Your own client record**, under **Your company**, links your company to a client in ITFlow, so your own internal tickets, assets and documentation have a home. You don't bill yourself, so that record isn't billed, and its tickets are your own work, never billable - picking it makes any not yet invoiced not billable. See [Your own company](/clients/clients#your-company). Setup makes one named after your company. On an install that has none, a note under it says so - pick yours if you keep one, or click **Create One** to make one named after your company. If yours is archived, the note says so - click **Restore**, or pick another. A lead isn't offered - it isn't a client yet. Picking a record also moves its vendors to [yours](/clients/vendors), merging any you already have. Picking another later undoes neither, so when the record you picked has tickets not invoiced yet, recurring tickets or vendors, **Save** asks first, saying how many - and whether its recurring invoices or contracts keep running.

### Offices {#offices}

If you work from more than one place, your other offices are the [locations](/clients/locations) of [your own client record](/clients/clients#your-company) - add, change and archive them there, like any client's. The **Main office** is the address and phone on the **Company** tab.

Each agent works from one office - anyone not put in another works from the main one. Pick someone's **Office** when you add or edit them in [Users](/admin/users).

- **Trips** - a new trip starts **From** the driver's office (see [Trips](/billing/trips)).
- **Ticket emails** - emails about a ticket show the address and phone of the office of the agent on it - the one it's assigned to, or the one sending it - at the bottom, with the address ticket emails come from.
- **Purchase orders** - a new one ships to the office of the agent making it (see [Purchase orders](/billing/purchase-orders)).

Invoices, quotes and contracts always show the main office. A location at the same address as the **Company** tab is the main office, so it isn't offered twice. Archiving or deleting a location puts those who worked there back in the main office.

### Logo and branding {#branding}

On the **Branding** tab of the Company details page, below the logos, pick the colour of the top bar, links, buttons and highlights, for everyone. The page takes on the colour as you pick it, and **Save** keeps it. In dark mode a dark colour, such as navy or black, is drawn in a lighter shade wherever it's text, an outline or a highlight, so it can still be read - a solid button or bar keeps the colour itself.

Then comes the **White-label key** - a key from the ITFlow project that takes "Powered by ITFlow" off the sign-in page, the client portal, shared links and client exports. Left empty, it shows. Above it, ITFlow says whether the key is in force and until when, and a week before it stops once it has run out. On an ITFlow that's [managed](/admin/managed-instances) by someone who sets the key, it's theirs to change - and one managed by a white-labeled ITFlow is [white-labeled as that one is](/admin/managed-instances#white-label), with no key to put in.

![The Branding tab](adm-branding.webp "Company details, Branding: your logos, the colour ITFlow is shown in and the white-label key")

Last, **Asset labels** sets what goes on every [asset label](/documentation/assets#labels) beside the asset's name, serial number and code: **Your logo** - the wide one - **Your company name**, **Your phone number** and **Your support email**, which is the address tickets come in on where tickets come in by email, else the email on the **Company** tab. Under each switch is what it prints. All but the logo are on to start with.

### Language, currency and timezone {#localization}

On the **Localization** tab of the Company details page: the **Language** dates and numbers are written in, the **Currency** you bill in - new clients, invoices and quotes start in it, and nothing already entered is converted - and the **Timezone** ITFlow keeps time in. It shows how money and the time now will look as you pick them. The language also sets the day weeks start on - on the calendar, Dispatch and project timelines.

![The Localization tab](adm-localization.webp "Company details, Localization: how money and dates are written, and the clock ITFlow keeps")

## Modules

Switch off the parts of ITFlow you don't use and they're hidden from everyone - from the menus, the dashboard, search, the reports, the client portal and the API, and from every other page too: a contact has no Tickets tab with ticketing off, and no Assets tab with IT documentation off. Nothing is deleted: switch a module back on and everything is still there.

A page or window of a module that is off says so, whatever leads there - a bookmark, a link in an old email or notification, an address typed in - and takes you back where you came from, or to the dashboard. An admin page goes to Modules. A link someone was sent - to a ticket, invoice, quote or contract, or a shared login or file - of a module that is off says it isn't available, without saying why. Shared links work again when IT documentation is back on, if they haven't run out. API calls for it get a 403 that says which module is off. Audit logs and old notifications still name its records, without linking them.

- **IT documentation**, **Ticketing**, **Invoicing and accounting**, **Calendar**, **Knowledge Base**, **Timesheets** and **Client portal** stand on their own. Switching off **Client portal** also signs out every contact signed in to it.
- **Dispatch** comes with **Ticketing**, and **Bookkeeping**, **Purchasing** and **Trips** come with **Invoicing and accounting**. Each is listed under the module it comes with, and is off while that module is - it fades when you switch that one off.

Everything starts on except **Purchasing** and **Timesheets**, which are off until you switch them on.

While a module is off the nightly run leaves its work alone, and [Maintenance > Cron](/admin/maintenance#cron) shows its jobs as **Not in use**. Switch it back on and the next run picks up what is due. Settings you save while a module is off keep what that module had.

What each one takes away:

- **IT documentation** - assets, credentials, networks, racks, certificates, domains, licenses, services, documents, files and shared links, with their templates, [Network Platforms](/admin/network-platforms), [Warranty Lookup](/admin/warranty-lookup), and the domain, certificate, warranty and service review notifications. Contacts, locations, vendors and tickets show no assets or documentation, and the client portal has no **Your IT** or devices.
- **Ticketing** - tickets, recurring tickets and projects, with their settings, statuses, templates, SLAs, canned responses and email routing. Contacts, locations, assets, vendors and services have no tickets, the calendar no booked tickets or projects, and the client portal no tickets or request forms. Email to ticket stops reading the mailbox, recurring tickets aren't raised and resolved tickets aren't closed.
- **Invoicing and accounting** - quotes, invoices, recurring invoices, payments, income, expenses, products, contracts and Unbilled Time, with their settings, taxes and payment methods, and the client portal's billing. Recurring invoices and expenses aren't made, autopay isn't charged and no payment reminders go out. **Bookkeeping**, **Purchasing** and **Trips** go with it.
- **Client portal** - contacts can't sign in, and its announcements no longer show there.
- **Dispatch** - the [Dispatch](/service-desk/dispatch) board. Tickets are still booked from the ticket, and show on the calendar.
- **Bookkeeping** - [Accounts](/finance/accounts), Transactions, Transfers, [Reconcile](/finance/reconciling) and [Importing statements](/finance/importing-statements). Switch it off when your books are kept somewhere else: nobody picks an account any more. Payments and income go into the account set as **Payments go into** in [Defaults](#defaults), and expenses come out of the one set as **Expenses come out of** - or the first account, when there's no default. An expense is paid by **The business** or **Paid personally**.
- **Purchasing** - To Order, [Purchase orders](/billing/purchase-orders) and Receiving.
- **Trips** - [Trips and mileage](/billing/trips), with the **Mileage** report and the trips in the [Tax package](/finance/tax-package).
- **Calendar** - the [Calendar](/service-desk/calendar), its events and the calendar feeds: a calendar subscribed to a feed stops getting it. Tickets are still booked, and booked work shows on [Dispatch](/service-desk/dispatch) and the dashboard.
- **Knowledge Base** - the [Knowledge Base](/service-desk/knowledge-base) and its articles.
- **Timesheets** - [timesheets](/timesheets/your-timesheet), Team, their settings and the [payroll report](/timesheets/payroll). No reminders go out, no leave is earned and closure days aren't filled in. See [Timesheets and payroll settings](/admin/timesheets).

Two modules have a switch of their own under them:

- **Public help center**, under **Knowledge Base** - the articles set for anyone to read, on a page of their own with no sign-in. Its link is under it, to copy or open, and **Let search engines list it**, for Google and the others to find its articles. See [The public help center](/service-desk/knowledge-base#help-center).
- **Let people sign up**, under **Client portal** - people at a client can make their own portal account, for the clients that let them. The clients that do are listed under it. See [Signing up](/admin/client-portal#signing-up).

![Modules](adm-modules.webp "Modules: the parts of ITFlow in use, with the parts that come with each under it")

## Custom links

**Admin > Lists > Custom Links** adds your own links to ITFlow's menus - your RMM, your team's wiki, a distributor's portal. There's a tab for each menu a link can show in, with how many it holds, plus **All menus**; **Archived**, the box button beside the search, lists the archived ones. Each link shows its icon, what it's for, where it shows and where it goes. A link whose address can't work is flagged.

![Custom links](adm-custom-links.webp "Custom links: each link, the menu it shows in and where it goes")

Click **New Link**, or **Edit** on a link's menu:

![The window for a custom link](adm-custom-link-form.webp "A link: how it will look in its menu, where it goes and its icon")

- **Looks like** shows the link in its menu as it will be.
- **Name**, and **Goes to** - a web address, a page of ITFlow such as `/agent/unbilled_time.php`, `mailto:`, `tel:`, or a remote tool such as `rdp:` or `ssh:`. A `javascript:` or `data:` address isn't allowed.
- **Open it in a new tab** switches itself on for another site and off for a page of ITFlow, until you change it.
- **Shows in** - the **Agent menu** (under **Tools**), the **Top bar** (as an icon, with its name when pointed at), the **Client portal**, the **Admin menu** (under **Links**) or the **Reports menu**.
- **Description** - shown when someone points at the link.
- **Icon** - search the icons, or type any Font Awesome icon's name.

On a menu's tab, drag the links into the order the menu shows them in, or use **Move Up** and **Move Down**. A new link goes at the end of its menu. **Copy** makes the same link again, to put it in a second menu too. **Archive** hides a link without losing it, **Restore** brings it back, and **Open** tries it.

## Numbering

Tickets, projects, quotes, invoices and recurring invoices each have a **Prefix** and a **Next number** - projects under **Projects** on the Tickets settings page, the others on their own pages. Each shows what the next one will be called, and the last one made, so you don't reuse a number by mistake.

The Tickets settings page's **Projects** section also has **Keep project tickets apart** - see [Keep project tickets apart](/service-desk/projects#apart).

The nightly report to the ITFlow project is on [Maintenance > Update](/admin/maintenance#telemetry).
