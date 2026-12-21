---
title: Vendors
description: The companies you and your clients deal with - internet providers, software makers, distributors - with their support line, account numbers and every case you've opened with them.
where: Vendors, or Clients > a client > Vendors
---

ITFlow keeps two kinds of vendor:

- **A client's vendors** - the companies a client depends on: their internet provider, their line-of-business software, their phone system. When something breaks, these are the people you call on the client's behalf, quoting the client's account number and PIN.
- **Your own vendors** - the companies *you* buy from: distributors, licensing partners, your accountant, your landlord. Expenses and products are linked to them, so you can see what you spend with each.

**Vendors** in the main menu shows your own vendors, with **Ours** and **Clients'**, beside **Archived**, to switch between them and how many each has. A client's **Vendors** shows just that client's.

[Your own company's client record](/clients/clients#your-company) has no vendors of its own: its **Vendors** shows your own vendors, the same list as **Ours**. A vendor added or imported there is one of yours, so it's offered for expenses and products. Vendors that were on that record are moved to yours - when you pick it in Company details, or merge a client into it - and keep what they're linked to. One you already have is [merged](#merge) into yours, unless the two have different account numbers - you're told which before you save. Its assets, licenses and tickets pick from your vendors, and its credentials, documents, files and services link to them.

### Who sees your own vendors {#who-sees-them}

Your own vendors take the **Vendors** permission in [Admin > Users > Roles](/admin/roles): **Read** to see them, **Modify** to add, edit, import and archive them, **Full** to delete and [merge](#merge) them. A client's vendors go with **Clients**, as the rest of that client does. The **Technician** role starts at **Read**, and **Accountant** at **Full**.

To keep technicians out of your suppliers' numbers, accounts and contacts, set the role's **Vendors** to **None**. Then:

- **Vendors** in the main menu opens your clients' vendors, without **Ours** - or isn't there for a role without **Clients** either - and your own vendors' pages can't be opened.
- Where a client's license, network, ticket or service names one of your vendors, they see its name - not its number, account, PIN or contacts - and it doesn't open.
- Search doesn't find your vendors, and their export can't be made.
- Expenses, products and purchase orders still show which of your vendors each is from.

![Your own vendors with their support line, account and spend](cl-vendors-ours.webp "Your own vendors: support line, hours, account number and PIN, and what you've spent with them this year")

Each row shows the vendor's support line with its extension, their hours and SLA, their support email and site, your account number with the PIN hidden until you click the eye, their main contact (with how many others there are), and - for your own vendors - what you've spent with them this year. Favorite vendors come first.

## Add a vendor

1. Go to **Vendors** (or a client's **Vendors**) and click **New Vendor**.
2. Fill in the tabs:
   - **Details** - the **Name** (the star at the end makes it a favorite, which lists it first), **What they are** to you (such as "Primary internet circuit"), and **Tags**.
   - **Support** - the **Support phone** and **Extension / option**, **Support hours**, **SLA**, **Support email**, **Support site**, **Status page** and the **Support portal** you open cases in. Write the **SLA** as how long they take to answer - *4 hours*, *Next business day*, *2 business days* - and a ticket [waiting on them](/service-desk/working-a-ticket#vendor-wait) tells its technician when they haven't answered in that time.
   - **Account** - the **Account number**, **PIN / passcode**, and your **Account manager** with their direct line and email. They become the vendor's main contact - anyone else there is added on its page.
   - **Notes**
3. Click **Create**.

To add many at once, use **Import**, under the arrow beside **New Vendor**, with a CSV spreadsheet - from a client's **Vendors** for theirs, or from your own **Vendors** for yours. See [Importing from a spreadsheet](/getting-started/importing).

### Start from a template

Common vendors - Microsoft, Dell, your local internet provider - can be set up once as a **vendor template** by an admin. Pick one under **Start from a template** at the top of the New Vendor window: the support details are filled in, and you add the client's own account number and PIN.

A vendor made from a template is kept in step with it: when an admin changes the template's support line or site, every client's vendor made from it changes too. See [License and vendor templates](/admin/license-and-vendor-templates).

## The vendor's page

The page is built around calling them.

![A client's vendor page with Call Support, the Support, Account and Contacts cards, and the Cases tab](cl-vendor.webp "A vendor's page: call them, quote the account number, reach the right person there, and see every case you've had with them")

- The star beside the name makes it a favorite - favorite vendors come first. Click it again to take it off.
- **Call Support** dials their support line with the extension, and **Email** and **Support site** are beside it.
- **New** starts something with them: a **Case with Them** (a ticket you're working with the vendor), a **License from Them**, an **Asset Bought from Them**, a **Portal Credential** for their site, a document or a file. For your own vendors there's also an expense.
- **Support** - phone, hours, SLA, email, support site and status page.
- **Account** - your account number and the PIN (hidden until you show it).
- **Contacts** - the people there: the account manager, the support engineer who knows the client's setup, billing. See [Contacts at a vendor](#contacts-at-a-vendor).
- **Notes**, such as who is allowed to call them.
- **Also used by** lists your other clients with the same vendor - handy when one of them has an outage.

For a client's vendor, the tabs list the **Cases** you've opened with them (with their reference numbers, open ones first), and the **Licenses**, **Assets**, **Domains**, **Services**, **Credentials**, **Documents** and **Files** that involve them, and **History**.

For one of your own vendors, the tabs are what you spend with them: **Expenses**, **Recurring** expenses, the **Products** you buy from them, any **Cases**, the **Client domains** they host, and **History**. The page also shows your spend this year, last year and in total. If you can open [your own company's client record](/clients/clients#your-company), the page also shows what it has from them: its cases with them under **Cases**, its **Licenses**, **Assets** and **Services** when it has any, and its **Credentials**, **Documents** and **Files**, to link.

## Contacts at a vendor

A vendor can have any number of contacts, each with a title, a phone and extension, a mobile and an email.

1. On the vendor's page, click **Add** on the **Contacts** card.
2. Type their **Name** and **Title** - such as "Account manager", "Support engineer" or "Billing" - and how to reach them.
3. Click **Add**.

One of them is the vendor's **main contact**, marked with a star: the first one added, until you pick another with **Make Main Contact** in the menu beside them. The main contact shows in the vendors list, and purchase orders go to them. **Edit** and **Delete** are in the same menu; when the main contact is deleted, the next one added becomes it.

The vendor's quick look shows every contact, and searching the vendors list or everywhere finds a vendor by a contact's name, email or phone number.

## Opening a case with a vendor

When you need the vendor to fix something - the internet is down, a server part has failed - raise a case:

1. Open the vendor and click **New > Case with Them**. This starts a ticket for the client, linked to the vendor.
2. Once the vendor gives you their case number, type it into **Their reference** in the ticket's Edit window.

The ticket shows a **Vendor** card with their support line, hours, SLA, account number and PIN, and your case number - copy buttons on the account and case numbers - so whoever picks up the ticket can chase the vendor without looking anything up. It also says how long the ticket has been [waiting on them](/service-desk/working-a-ticket#vendor-wait) - **Start Waiting on Them** when you opened the case by phone or in their portal. See [Working a ticket](/service-desk/working-a-ticket).

> [!TIP]
> Wondering whether an outage is the vendor's fault? Their **status page** is linked from the vendor's quick look, the vendors list and the tickets they're on.

## Merge duplicate vendors {#merge}

When the same vendor has been added twice, what you spend with them and what you have from them end up split between the two. Merge them into one:

1. Open the vendor you want to go - the duplicate - and click **⋮ > Merge into Another Vendor**. It's in the vendor's menu on the list too. To merge several, tick them on the list and click **Bulk Action > Merge into One**.
2. Pick the vendor to keep under **Into**. One with the same name is picked for you.
3. Tick **I understand this can't be undone**, and click **Merge**.

Everything the duplicate had moves to the kept vendor: expenses and recurring expenses, purchase orders, products, cases, licenses, assets, domains, networks, services, credentials, documents, files, contacts and tags. The merchants [statements](/finance/importing-statements) remember for it move too.

The kept vendor's details stay as they are. Any that are blank are filled from the duplicate, and where the two differ, the duplicate's go in the kept vendor's notes - except its PIN. The duplicate is left archived, named "*Name* (merged into *Other*)". Delete it once you're happy.

Only vendors on one list can be merged - your own, or one client's. Merging takes **Full** on **Vendors** for your own, and on **Clients** for a client's.
