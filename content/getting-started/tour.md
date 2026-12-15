---
title: Finding your way around
description: How ITFlow is laid out - the top bar, the menu down the left, and the way everything for one client sits together under that client.
where: Every page
---

ITFlow has three parts on every page: the **top bar** along the top, the **menu** down the left, and the page itself. Most of your day is spent inside one client at a time, so ITFlow keeps everything for a client - its tickets, devices, logins, documents and invoices - together under that client.

![The ITFlow dashboard, with the menu on the left and the top bar along the top](gs-dashboard.webp "The dashboard: the top bar, the main menu, and what needs your attention today")

## The top bar

From left to right:

- **☰** hides or shows the menu, to give a wide list more room. ITFlow remembers your choice.
- **Across Clients** shows the contacts, locations and documentation of every client together. See [Across clients](#across-clients) below. On a phone it's just its icon.
- **Search everywhere** finds anything in ITFlow by name, number, phone number or IP address. Press <kbd>Ctrl</kbd> <kbd>K</kbd> from any page to open it. See [Searching](/getting-started/search).
- The **bell** shows your notifications, with a count of the unread ones. See [Notifications](/getting-started/notifications).
- **Your name** opens a menu with **Account** (your profile, password and preferences), **Administration** if you are an admin, and **Logout**.

![The menu under your name, with Administration, Account and Logout](gs-user-menu.webp "The menu under your name")

## The main menu

The main menu is grouped by the kind of work:

| Group | What's in it |
|---|---|
| (top) | **Dashboard**, **Clients**, **Vendors**, **Calendar** and **Knowledge Base** |
| **Support** | **Tickets**, **Calls** - once a phone system or texting is set up - and **Projects** |
| **Billing** | **Quotes**, **Invoices**, **Contracts**, **Products** and **Purchasing** |
| **Finance** | **Payments**, **Expenses** and **Accounts** |
| **Tools** | **Reports**, [**Archived**](/getting-started/lists#archived) - everything archived lately, to restore - and any links your admin has added |

The numbers beside an item tell you how many are waiting there: open tickets, unpaid invoices, tickets waiting to be billed and so on.

Some items open a few pages, with tabs across the top to move between them: **Calendar** has **Dispatch**, **Tickets** has **Recurring**, **Calls** has **Texts**, **Invoices** has **Recurring** and **Unbilled Time**, **Expenses** has **Recurring** and **Trips**, **Accounts** has **Transactions**, and **Purchasing** has **To Order**, **Purchase Orders** and **Receiving**.

> [!NOTE]
> You only see the parts of ITFlow your role can open. A technician who doesn't handle billing won't see Billing or Finance at all. Your admin sets this up in [Roles and permissions](/admin/roles). Whole parts of ITFlow can also be switched off in **Admin > Settings > Modules**.

## Working inside a client

Open a client from **Clients**, from search, or by clicking its name anywhere it appears. The menu on the left changes to that client's menu, and every page you open from it shows only that client's records.

![Inside a client: the client menu on the left and the client overview](gs-client-menu.webp "Inside a client, the menu shows that client's records, with counts")

The client menu has:

- **Overview** - the client at a glance. See [The client overview](/clients/overview).
- **Contacts**, **Locations**, **Vendors** and **Calendar**
- **Support** - the client's **Tickets**, with their **Recurring** tab, and **Projects**
- **Infrastructure** - **Assets**, with their **Racks** tab, and **Networks**
- **Web & Security** - **Credentials**, and **Domains**, with their **Certificates** tab
- **Documentation** - **Licenses**, **Services** and **Files**
- **Billing** - the client's **Quotes**, **Invoices**, with their **Recurring**, **Unbilled Time** and **Payments** tabs, **Contracts** and **Trips**

The client's audit log and shared links open from their **Overview** - **Audit log**, on the **Recent activity** card, and **All shared links**, on the **Shared links** card.

**Calendar**, **Services** and **Trips** stay out of the menu while the client has none of them, to keep it short - when at least two are empty. **More**, at the bottom of the menu, shows them, such as to add a client's first rack. Each one shows as soon as the client has something there.

Every page inside a client starts with the client's header: their initials, name, industry and tags, with their primary location, open tickets and balance. Click the arrow at the left of the header to see more about them. The **⋮** button on the right has **New Ticket**, **New Project**, **Edit Client**, **Export Data**, **Client Review** and **Offboard & Archive**.

### Switch to another client

Click the client's name at the top of the client menu and pick another client. You stay on the same page - from one client's Assets straight to another's Assets.

**All Clients**, above the client's name, takes you back to the clients list - or, on a record you opened from a list of every client's, back to that list, such as **All Tickets**. The clients list is also at the foot of the switcher, as **All Clients**, wherever you are.

## Across clients

**Across Clients**, in the top bar, shows the documentation of every client together. Its menu has contacts, locations, assets (with racks), networks, credentials, domains (with certificates), shared links, licenses and services - pick one to go straight to that list for every client. Every client's vendors are in the main menu's **Vendors**, under **Clients'** - see [Vendors](/clients/vendors). Use it when you are looking for something and don't know which client has it, or to see every client's expiring certificates at once.

Once you're there, the menu on the left lists them all, to move from one to another. **Back** at the top of it returns you to the main menu.

![Across clients, showing credentials across every client, with its menu open](gs-across-clients.webp "Across clients: the documentation of every client, from the top bar")

> [!NOTE]
> Across clients used to be **All Client Docs**, in the main menu. With IT documentation switched off in [Admin > Settings > Modules](/admin/settings#modules), it has only contacts and locations.

## The dashboard

The **Dashboard** is the first page you see when you sign in. What it shows depends on your role:

- **Needs attention** along the top: tickets past their SLA, unassigned tickets, overdue projects, overdue invoices, what's **To bill** - tickets, expenses and trips waiting for an invoice - what's **To pay back** - expenses your team paid for themselves and the driving they did in their own vehicles - and what's **Expiring soon** - domains, certificates, licenses and warranties in the next 30 days. Click any of them to open a list of exactly those.
- **Your day**: your open tickets, your schedule for the week, the time you have logged this week, and tickets opened against resolved. Admins also see open tickets for each technician.
- **Finance**, if your role covers sales or the books: income, expenses and profit for the period you pick at the top right, cash flow, money owed to you, your top clients, your account balances, and income and expenses by category.

On a new install, admins also see **Finish setting up** at the top, until every step of [Get started](/install/after-install#dashboard) is done or skipped.

## Administration

Admins have an **Administration** item under their name in the top bar. It has its own menu - **Get started**, then Setup, Settings and Maintenance, each a heading with its entries under it - and **Back** to return. An entry that holds several pages, such as **Lists**, **Integrations** or Settings' **Billing**, has a tab for each across the top of them. See [Settings](/admin/settings) for where to start.

## Light or dark

ITFlow can be light or dark. Pick one under your name > **Account** > **Preferences**. See [Your account](/getting-started/account).

## On a phone or tablet

ITFlow works on a phone. The menu folds away behind the **☰** button, pages stack into one column, and drop-down lists come up from the bottom of the screen. The ticket, credential, asset and contact lists show each row as a card: its name and **⋮** menu on top, then every other column with its label - a ticket's status, priority and agent still change with a tap. The column names above the cards sort the list, as they do on a computer.
