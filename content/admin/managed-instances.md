---
title: Managing other ITFlow installs
description: Run other ITFlow installs from your own - see how each is doing, who its agents are and its history, have their problems open tickets, update them, set their seat limit and white label, sign in as support, and make one read-only or suspend it.
where: Support > Managed Instances
access: Agents with access to Support; admins set problem tickets
---

One ITFlow can manage others: your clients' own ITFlows, a reseller's, or the ones you host. Each one checks in with yours every minute, so you see how they're all doing in one list - and their problems can open tickets - and from there you can update them, set how many agents they can have and their white-label key, sign in to one as support, and make one read-only or suspend it.

The ITFlow that manages is the **manager**; the ones it manages are **instances**. Any ITFlow can be either, or both - a reseller's ITFlow can be managed by its provider and manage its own clients'.

## Turn it on {#turn-on}

Managed mode is off on every ITFlow until a line in its `config.php` turns it on - see [config.php](/install/config-php#managed). Each side has its own line, added to the end of the file:

| On | Add | And it gets |
|---|---|---|
| The manager | `$config_enable_managed_instances = true;` | **Managed Instances**, under **Support** in the main menu, and the Managed Instances cron job |
| Each instance | `$config_enable_managed_by = true;` | **Admin > Managed By**, the Manager Check-in cron job and support sign-in |

A reseller's ITFlow that is managed and manages others has both lines. An ITFlow with neither shows nothing of managed mode - no menu entries, pages or cron jobs.

Taking a line out again keeps what's there. An instance stays connected but stops checking in, so its manager sees it go offline, and nothing the manager set is locked any more - read-only and suspended included. A manager keeps its instances: their check-ins are turned away until the line is back, and then they carry on.

## Who can do what {#access}

**Managed Instances** is under **Support** in the main menu. A client's own pages show it under Support too, once the client has an instance, listing just theirs - **New Instance** there starts one for that client. What an agent can do goes by their role's **Support** level - see [Roles and permissions](/admin/roles):

| Support level | Can |
|---|---|
| Read | See the instances and their pages |
| Modify | Add and edit them - their backups included - make connection codes, update them, make them read-only or suspend them, sign in as support, clear their errors and put errors on tickets |
| Full | Delete their backups, and remove and delete them, as well |

Agents see only the instances of the clients they can open, and the ones that are your own. Which problems open tickets is for an admin to set.

## Add an instance

1. Go to **Support > Managed Instances** - or a client's **Managed Instances** - and click **New Instance**.
2. Give it a **Name**, and pick the **Client** it belongs to, if it's a client's. **Address** is where it will be reached, such as `itflow.ravenwooddental.com` - it goes in the [setup command](#set-up-new). Once it connects, its address is the one it says it has.
3. On **Seats & updates** and **Access**, set what you want to control now - you can change it any time.
4. Click **Create**. Its page opens with a **connection code**.
5. Copy the code. It's shown this once, and works once, for a week.
6. On the other ITFlow - with managed mode [turned on](#turn-on) there too - an admin goes to **Admin > Managed By**, pastes the code and clicks **Connect**.

![A new instance and its connection code](adm-managed-instance-connect.webp "A new instance, waiting for its code")

The instance needs to be on the same version of ITFlow or newer, with cron running - it checks in from cron. It calls your ITFlow at its address, so that has to be reachable from where the instance is; nothing ever connects to the instance, so it can sit behind a firewall.

Your ITFlow can sit behind a web application firewall - ModSecurity with the OWASP Core Rule Set, say - with nothing to exclude for check-ins: an instance sends its report encoded, so the cron command and error text in it don't look like an attack. An instance on an older version sends it as plain text until it's updated, and a firewall may turn that away - its **Managed By** page says "The manager answered 403". Update it, or exclude the rule the firewall names for `/api/managed/checkin.php` until you do.

Lost the code, or moving the instance to a new server? **New Connection Code** in its menu makes another; the old one stops working, and whatever connects with the new one takes the place of what was connected.

### Set up a new install and connect it in one go {#set-up-new}

For an install you're setting up yourself - one you host for a client, say - the page also gives a command for [setting up from the command line](/install/manual#setup-cli) under **Setting up a new install for it?**, with the code in it. It fills in what your ITFlow knows: the address, and the client's company name, primary location, phone, website and tax ID, with its primary contact as the first admin - and their phone, when none of the client's locations has one. The language, currency and timezone are guessed from where the client is: the currency its country uses, not the one you bill it in, and the timezone its state or province is in. Check those three before you run it.

1. Download ITFlow into the new install's folder, and make an empty database for it - in the hosting control panel, if it has one.
2. Copy the command, and run it in that folder as the user that owns its files.
3. It asks for the database, and anything else it couldn't fill in - the country, when the client's location doesn't have one.
4. It sets ITFlow up and connects it with the code. Managed mode is turned on in its `config.php` and kept on (`--manager-required`), so its admins can't disconnect it. Take that option off the command if they should be able to.
5. It shows the password it made for the first admin - give it to them by a [secure link](/documentation/shared-links) - its backup key, and its cron job.
6. Add the cron job: in the crontab, or in the hosting control panel as a cron job that runs every minute with the command it shows.

Until its cron job runs, the instance shows as **Waiting for its cron job** here, with the command to add. Once it runs, the instance checks in every minute.

## See how they're doing

![Managed instances](adm-managed-instances.webp "Managed instances: each one's version, health, seats and last check-in")

The list shows each instance with its version and whether an update is waiting - a security update stands out - and whether it updates itself; what needs a look; its agents against its seat limit; its **Last 30 days** - tickets opened, how many of its agents signed in and when one last did, and API calls; and when it last checked in. Sort by **Last 30 days** to find the ones that are hardly used. A green dot is checking in, a red one has stopped, and a yellow one is a new instance **Waiting for its cron job** - connected, but its cron has never run.

Click an instance for everything it reported:

![An instance](adm-managed-instance.webp "An instance: what needs a look, what it's been asked, what you set and what it reported")

- **Health** lists what needs a look: cron switched off or not running, a database update not applied, the last update failed, an update or security update waiting, the last backup failed or none for three days, errors logged today and the categories they were logged under, every seat taken - or **All good**. A problem that has opened a [ticket](#problem-tickets) links to it.
- **Errors** shows the newest errors it has logged, in full. See [Errors](#errors).
- **Backups** lists its backups, and how they're made and kept. See [Backups](#backups).
- **Agents** lists who holds its seats: each active agent's name and email, their role, whether they sign in with MFA, and when they last signed in - then the invites waiting, with the day each runs out. API accounts are marked, and take no seat. Its support user isn't there, as it takes no seat either. An instance on an older version shows only how many, until it's updated.
- **History** is how it has done day by day - its agents, clients, storage, uptime, errors and backups - and how much it's used. See [History](#history).
- **Requests** is what you've asked it to do - updates, checks for updates, clearing its errors and deleting backups, yours and automatic ones - and how they went.
- **The instance** has its version, branch and database, when it last checked for updates, its agents and clients, last backup, cron, errors today, storage, PHP, time zone and where it checks in from. Under **Errors today**, the count and each category open those errors under [Errors](#errors). An instance on an older version doesn't send its errors, so there they [sign you in to it as support](#sign-in-as-support) on its **App Logs** instead, showing just those errors.

You're notified when an instance stops checking in for ten minutes - or, for a new one, that it's still waiting for its cron job - and again when it's back, and when an update on one fails. Turn on [problem tickets](#problem-tickets) to have its problems open tickets as well.

### Errors {#errors}

Each instance sends its errors with its check-in every minute, in full - when it logged each one, its category and what it says. The newest show under **Errors** on its page; **View all** lists every one it has sent, newest first, to search and to filter by category. **Last 24 hours** has the day's, and **Not on a ticket** the ones nobody has put on a ticket yet.

![Errors](adm-managed-instance-errors.webp "Errors: an instance's errors in full, with the ticket each went on")

Click an error to put it on a ticket:

![Add Error to Ticket](adm-managed-error-ticket.webp "Add Error to Ticket: the error in full, one of its client's open tickets, and a note")

- **Add to Ticket** puts it on one of the instance's client's open tickets, as an internal note with the error in full and your note under it.
- **New Ticket** opens a new ticket for the client with the error filled in. **New Ticket** is in each error's menu too.
- Either way the error shows the ticket it went on. An instance with no client puts them on your own client record's tickets, set in [Company details](/admin/settings#company-details) - with neither, on any client's.

**Clear** - **Clear Errors** on the full list - clears the instance's app log for you:

![Clear Errors](adm-managed-clear-errors.webp "Clear Errors: what to clear, how old and which category")

- **Clear** - just errors, errors and warnings, or every entry.
- **Logged** - any age, or older than a day, a week, 30 days or 90 days.
- **Category** - one, or all of them.

It clears them at its next check-in, within a minute, and puts that in its own audit log. The errors kept here go too, once it has, and **Requests** shows the clear with what it cleared. Errors are kept here for 90 days.

An instance shows its errors, and can be cleared from here, once it's on 26.12.10 or later. Until then **Errors today** under **The instance** still has how many, and opens its own error log.

### Backups {#backups}

**Backups**, on an instance's page, lists the backups it has - each one's type, whether it was scheduled or who started it, when it was made, its size, and whether it worked - with how many there are and the space they take. Under them is how they're made and kept, and whether that's set from here or by its own admins.

![Backups](adm-managed-instance-backups.webp "Backups: an instance's backups, and how they're made and kept")

**Set from Here** - **Change** once it is - opens its **Backups** tab, also in **Edit**:

![Edit Instance: Backups](adm-managed-instance-backup-settings.webp "Edit Instance's Backups tab: when backups are made, what they are and how many are kept")

- **Backups** - **Every night**, or **Off** for none on a schedule. **Its admins decide** leaves them to the instance, as before.
- **At** - the time of the nightly one, in the instance's own time.
- **Each one is** a **Full Backup** or **Database Only**.
- **Keep** - how many of each type it keeps, the newest. Older ones are removed each night.

It takes them at its next check-in, and its audit log says so. While they're set from here, its admins see on their own [Backup](/admin/maintenance#backup) page that you set them, and can't change the schedule, the type or how many are kept - but they can still back up and download. Change them there some other way and it puts yours back at its next check-in. Back to **Its admins decide**, they're theirs again, as they were left.

To delete backups - with Full Support access:

- The bin on a backup deletes that one, the newest included.
- **Delete** deletes them by type - or every type - and age: any age, or older than a day, a week, 30 days or 90 days. It always keeps the newest finished backup of each type, and never touches one waiting or being made.

![Delete Backups](adm-managed-delete-backups.webp "Delete Backups: which type, and how old")

It deletes them at its next check-in, within a minute; until then each one shows as waiting. Its audit log says what was deleted, and its admins are notified. **Requests** shows each delete, and how many it deleted and the space that freed.

An instance shows its backups, and takes backup settings and deletes from here, once it's on 26.12.10 or later.

### History {#history}

**History**, on an instance's page, shows how it has done a day at a time, over **30 days**, **90 days** or **1 year**:

![History](adm-managed-instance-history.webp "History: an instance's agents, clients, storage, uptime, errors and backups over 90 days")

- **Agents** against its seat limit, with the invites waiting, and its **Clients**.
- **Storage** - its uploads and its database.
- **Uptime** - the minutes each day it wasn't checking in, counting only gaps of more than ten minutes, with the latest gaps listed: when each started and how long it lasted.
- **Errors** each day, with the categories they came under over the period.
- **Backups** - a strip of the days: a backup made, one that failed, or none.

Under **Usage**, the same period shows how much it's used, as it counts it by its own date:

![Usage](adm-managed-instance-usage.webp "Usage: tickets, replies, sign-ins, billing, email and API calls over 90 days")

- **Tickets** opened and resolved each day, and how many came in by email.
- **Replies** - replies and notes by its agents.
- **Signing in** - how many of its agents signed in each day, how many signed in over the last 30 days, and the client portal sign-ins.
- **Billing** - invoices made and payments recorded.
- **Email** sent, and email that failed.
- **API calls**, with the keys that made the most of them, by name.

Over a year, the bar charts and backups go by the week. History is kept for good - a line a day for each instance - from the day your ITFlow started keeping it; there's none from before. An instance shows its usage once it's on a version that counts it.

> [!NOTE]
> Instances send how they're doing and who their agents are - never tickets, documents, credentials, invoices or contacts. They send the list of their backups, never the files. They send their errors in full, and an error can hold a client's email address or a ticket's subject. Of their use they send only counts - how many tickets, replies, invoices, payments, sign-ins, emails and API calls, with each API key's name. Their admins can see exactly what's sent on **Admin > Managed By**.

## Problem tickets {#problem-tickets}

An instance's problems can open tickets, so they land in your queue with the rest of your work. It's off to start with.

1. As an admin, on **Support > Managed Instances**, click **Problem Tickets**.
2. Pick which **Problems open tickets**:
   - **Problems** - it has stopped checking in, cron isn't running, an update failed, its database update isn't applied, or a security update is waiting on one that doesn't update itself. These open at High priority.
   - **Problems and warnings** - those, and its backups failing or none for three days, and errors being logged. Warnings open at Medium.
3. Pick a **Ticket category** for them, if you like, and click **Save**.

![Problem Tickets](adm-managed-problem-tickets.webp "Problem Tickets: which problems open tickets, and their category")

- A problem opens a ticket once it has lasted ten minutes, so a blip doesn't. A ticket for errors lists the day's newest ten in full. The ticket is on the instance's client - or, when it has none, on your own client record, set in [Company details](/admin/settings#company-details); with neither, it waits until one is set. It says what's wrong, with the instance's address, version and last check-in, what to look at, and a link to its page here.
- The same problem coming back goes on its ticket as a note while that isn't closed, and reopens it if it was resolved.
- When the problem clears, the ticket gets a note and is resolved - unless someone has written on it, and then it stays as it is for you to close.
- A new instance waiting for its cron job opens none, and neither does a suspended one. A problem already there when you turn this on opens a ticket too, once it has lasted ten minutes.
- On an instance's page, each problem under **Health** links to its ticket.

## Update instances

When an update is waiting, **Update to** on its page (or **Update Now** in its menu in the list) updates it: it picks the request up at its next check-in, then updates its files and database in the background, the same as **Update ITFlow** on its own [Update page](/admin/maintenance#update). The page shows it updating and refreshes itself until it's done. **Check for Updates** in its menu has it check straight away.

Or let it update itself: on **Seats & updates**, set **Updates** to **Automatically** and how many days to **Wait** after a release comes out. A release with security fixes goes on at its next check-in, without waiting. If an automatic update fails, it isn't tried again for six hours.

![Seats and updates](adm-managed-instance-form.webp "Seats & updates: the seat limit, updates and white-label key")

Either way, the instance's own admins can't update it - its Update page says it's updated from you.

## Seats and white label

On **Seats & updates**:

- **Seat limit** - how many active agents it can have. API / service accounts don't count, as nobody signs in as them, and nor does your support user. Invites waiting count, so a seat is there when they join. Its admins can't add agents past it. Left empty, its own `config.php` decides, as on any ITFlow.
- **White-label key** - a key from the ITFlow project that takes "Powered by ITFlow" off it. While it's set here, its admins can't change it; take it out and white label is theirs to set again.

### White label without a key {#white-label}

When your own ITFlow is white-labeled - its key is in [Company details](/admin/settings#branding) - every instance it manages is white-labeled too, with no key of its own. It takes that at its next check-in, and loses it at the one after your key runs out or comes out.

- Your key is checked on the instance at each check-in, and never kept there - only how long it lasts is.
- Its admins see on their **Company** settings that you've white-labeled it, with no key to put in.
- A **White-label key** set for one instance on **Seats & updates** is used for it instead of yours.
- An ITFlow that isn't white-labeled passes nothing on - its instances need keys of their own.

On an instance's page, **White label** under **Set from here** says it's on as yours is, and **The instance** says whether it's white-labeled and how. It needs the instance to be on 26.12.10 or later.

## Read-only and suspended

On **Access**, or from **⋮** on its page:

- **Read-only** - its people can sign in, look around, export and download, but nothing can be changed: agents, the client portal and guest links alike. Mail still goes out, and backups and updates still run. Every page says so.
- **Suspended** - nobody can use it. Agents, the client portal, guest links and the API get a notice instead, with your email and phone. Its data stays as it is, and backups and updates still run.

![A suspended instance](adm-managed-suspended.webp "What a suspended instance's people see")

Add a **Message** to say why - "Your subscription has ended - call us to carry on". **Make it active** puts it back. Each change takes effect at its next check-in, within a minute. While it's read-only or suspended, its other background jobs wait, and run once it's active again.

## Sign in as support

**Sign In as Support** opens the instance in a new tab, signed in as its support user - an admin, so you can see what its people see and put things right.

- No password is involved: the link is signed by your ITFlow, works once, and only for two minutes.
- The session lasts two hours. A banner across every page says it's a support session, from whom, and when it ends.
- It works when the instance is read-only or suspended too.
- The support user doesn't take one of its seats, and can only be signed in to from your ITFlow.
- It can't open saved passwords - that takes a user's own password - so a support session can't see or change them, set anyone's password or make API keys. Invite people instead, or ask one of its admins.
- Each sign-in is in its audit log with your name, and its agents are notified. Yours records it too.

## Remove an instance

**Remove**, in its menu, stops managing it. At its next check-in it lets go: what you set comes off it - the seat limit, the white-label key, and the white label it had as yours - its support user is archived, and it's an ordinary ITFlow again. Its data stays where it is. Removed instances are under **Removed**, beside **Managed** at the top of the list, where they can be deleted.

## Being managed {#managed-by}

**Admin > Managed By** is the instance's side. Before it's connected, it's where the connection code goes. After, it shows who manages it and how to reach them, when it last checked in - or why it couldn't - and what the manager sets, with everything else still yours.

![Managed By](adm-managed-by.webp "Managed By: who manages this ITFlow, what they set, and what it tells them")

**Check In Now** checks in straight away rather than waiting for cron - after the manager makes it active again, say. **Disconnect** stops it being managed: the manager is told, its support sign-ins stop, and what it set comes off.

Restoring a backup on the instance - one of its own, or one from another ITFlow, as when you move a customer's own ITFlow onto one you host - keeps it connected, with what you set. A backup restored onto a new install doesn't bring a connection with it: connect the new install with **New Connection Code**.

> [!NOTE]
> For an ITFlow you host for a customer, add `$config_manager_required = true;` to its `config.php`. It turns **Managed By** on, as `$config_enable_managed_by` does, and its admins then can't disconnect it.
