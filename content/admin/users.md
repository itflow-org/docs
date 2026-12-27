---
title: Users
description: The agents who sign in to ITFlow - inviting them, their role and the clients they see, two-step sign-in, what each costs an hour, and what to do when someone leaves - and every client's portal logins in one list.
where: Admin > Users
access: Admins
---

Users are your team: everyone who signs in to ITFlow to work. Your clients' contacts sign in to the client portal instead - see [Giving contacts access](/portal/access) - and the last tab here, **Client portal**, lists them all: see [Client portal logins](#client-portal).

![The users list](adm-users.webp "Users: each agent's role, how they sign in, the clients they see, what an hour of their time costs, and when they last signed in")

Each row shows the agent, their **Role**, whether they can sign in and how (with or without two-step sign-in), the **Clients** they can see, and when they **Last signed in** and from where. The tabs show **Users**, **Admins**, **No MFA** (not using two-step sign-in), **Disabled** and **Invited** (people asked to join who aren't in yet); **Archived**, the box button beside the search, switches to the archived ones. **Client portal**, at the end, isn't your team - it's your clients' contacts.

Your own row can't be changed here - that's your [account](/getting-started/account) - so you can't lock yourself out by mistake.

## Invite someone

You invite people rather than set a password for them: they're emailed a link, and choose their own password when they join. Nobody else ever knows it - their password also unlocks their copy of the [credential vault](/documentation/credentials) - so there's no password to pass on, write down or email.

1. Click **New User**.
2. On **Details**, add their **Name**, the **Email** they sign in with, and their **Role** - what they can see and change (see [Roles](/admin/roles)). A picture is optional - click their initials to add one (see [Change a picture](/getting-started/account#picture)). If your own client record has locations, pick the **Office** they'll work from (see [Offices](/admin/settings#offices)).
3. On **Sign in**, leave **Invite them** picked. Switch on **Require it** under **Multi-factor authentication** to make them set up two-step sign-in as they first sign in.
4. On **Client access**, limit them to some clients if you need to (see below).
5. Click **Send Invite**.

![The New User window](adm-user-new.webp "New User: their picture, details and role, how they get in, and which clients they see")

![New User's Sign in tab](adm-user-invite.webp "Sign in: invite them - they choose their own password - or set one now, and whether multi-factor authentication is required")

They get an email from you with **Accept the invite**. Until they use it, they're on the **Invited** tab, not your list of users. The link works for 7 days.

> [!NOTE]
> With no email set up, **Invite them** gives you the link instead, at the top of **Users** - send it to them yourself, by chat, text or your own email. It's only shown that once. To set up email, see [Mail](/admin/mail).

**Set a password now** is still there, if you'd rather: type one, or make one up with the wand, and give it to them yourself - nothing is emailed. They should change it once they're in.

### Invite several at once {#invite-several}

For a few new starters, or a whole team moving to ITFlow, pick **Invite Several** from the menu beside **New User**:

1. Under **Who**, put one person on each line - `Jane Doe, jane@example.com`, `Sam Lee <sam@example.com>`, or just the email, and the name is made from it (`alex.morgan@example.com` becomes Alex Morgan). Up to 50 at a time.
2. Pick the **Role** they all get, and the **Office** if your own client record has locations.
3. Switch on **Require multi-factor authentication** if they should all set up two-step sign-in.
4. Click **Send Invites**.

![Invite several users at once](adm-user-invite-bulk.webp "Invite several: one per line, all with the same role")

Each gets their own invite email, as from **New User**. Anyone who already has an account, or a line with no email address in it, is skipped, and the message says which. If you run out of seats part way, the rest aren't invited. Limit someone to some clients from their **Client access** once they've joined. It needs email set up - without it, invite them one at a time to get each link.

### Joining

The link opens a page that says who invited them and as what. They check their name, choose a password - twice - and click **Join**. From then they're an agent with the role, two-step sign-in and clients you set, and sign in on the usual page. You're notified in ITFlow, and their quick look says whose invite they joined from.

![Joining from an invite](adm-user-join.webp "The page the invite opens: their name and their own password")

A link that has run out, been used or cancelled says so, and who to ask for another.

### Invites waiting

The **Invited** tab lists everyone invited who hasn't joined yet - their role, whether the link is still good or has **Run out**, two-step sign-in, the clients they'll see, and who invited them and when it was emailed.

![Invites waiting](adm-users-invited.webp "Invited: who is asked to join, and whether their link is still good")

From a row's menu:

- **Send Again** emails them a new link, good for another 7 days. The one sent before stops working.
- **Get the Link** makes a new link for you to send them yourself, shown once at the top of the page. The one sent before stops working.
- **Cancel Invite** stops the link working.

![An invite link to pass on](adm-user-invite-link.webp "Get the Link: shown once, to send them yourself")

To change an invite - a different role, say - use **New User** again with the same email. Their invite takes what you set now, and they're sent a new link.

If your installation has a limit on agents, an invite waiting holds a seat until it's accepted, cancelled or runs out, so there's one for them when they join. On an ITFlow [managed by another](/admin/managed-instances#managed-by), the manager may set the limit; its support user, marked **Support**, doesn't take a seat. Nor does an [API / service account](#service-accounts).

Once someone has joined, **Edit** on their **Details** tab also has their **Calendar color** - the colour their booked tickets and the events assigned to them are drawn in on the [calendar](/service-desk/calendar#colours). They can change it themselves under **Account > Preferences**.

### Their contact {#contact}

With [your own company's client record](/clients/clients#your-company) set, **Edit** also has **Contact**: them, as a contact on that record. Their title, department, phones and the devices assigned to them are kept there, and show on their quick look here and on their profile - edit them on the contact. If a contact there has their email and isn't linked yet, it's picked for you - **Save** links them, or pick **None**. The **+** beside it makes a new contact with their name and email filled in. To link yourself, pick your contact on your own **Account > Profile**.

Each contact is one agent's, and a contact who signs in to the client portal can't be picked - an agent's contact signs in as an agent. An email of their own to the support mailbox is a ticket on your own record, as their contact, whichever address they write from - see [Email to ticket](/admin/tickets#email-to-ticket). Their signature can take their title, department and phones from it too - see [Your account](/getting-started/account#profile). The contact shows **Agent** and their picture when it has none of its own, and it has no client portal login. Deleting the contact takes the link off; the agent stays.

## Which clients they see

By default an agent sees every client. On **Client access** you can set each client to:

- **Only** - limits them to the clients marked Only. With none marked, they see every client.
- **Never** - keeps them out of that client, whatever else is set.

This suits a contractor who looks after one client, or keeping a sensitive client to a few people. Admins always see every client.

## Two-step sign-in

The **No MFA** tab shows who isn't using two-step sign-in. Tick users and use **Bulk Action > Require MFA**: they're asked to set it up at their next sign-in, and can't turn it off.

If someone loses their phone, open them with **Edit** and use **Reset it** under **Multi-factor authentication**, or **Reset MFA** from their row's menu. Their authenticator app, their [security keys](/getting-started/account#security-key), their [passkeys](/getting-started/account#passkeys) and their remembered browsers are forgotten, browsers they connected with the [browser add-on](/documentation/browser-add-on) are disconnected, and they set it up again. **Reset MFA** shows for an agent with only passkeys, too.

**Forget Remembered Browsers**, in the bulk menu, makes them enter a code again everywhere.

## Set a new password {#new-password}

For an agent who has forgotten theirs: open them with **Edit**, type a **New password** on their **Sign in** tab - or make one up with the wand - and save. Give it to them yourself. They're emailed that it changed, and should change it once they're in. Browsers they connected with the [browser add-on](/documentation/browser-add-on) are disconnected.

Their password also opens their copy of the [credential vault](/documentation/credentials) key, so setting it gives them a new copy, from yours. That needs your own credentials open. If they're locked - you signed in with a passkey, an identity provider or a mail password - their password stays as it is, so they don't lose the copy they have, and you're told why when you save. Sign out and back in with your password, then set it.

The same goes for a **New User** you set a password for while your credentials are locked: they're made, but you're told they can't open credentials until you set their password again.

## Labor costs {#labor-costs}

With invoicing and accounting on, the list shows what an hour of each agent costs the company - their wage, plus payroll taxes and benefits - under **Cost an hour**. [Client Profitability](/finance/reports#client-profitability) costs the hours on each client's tickets at these rates, so it can show what each client really earns you. Each shows their own rate now, **Default** and the company default's amount, or **Not set**.

Only admins see it. The audit log records that an agent's rate was set, but never the amount.

### Set an agent's rate {#rate}

Click their cost an hour, or **Labor Cost** in their menu. Their window lists their rates, newest first. Under **A new rate**, enter the **Cost per hour** and the date it **Counts from**, then click **Save the Rate**.

![An agent's rates](adm-labor-cost-rates.webp "An agent's rates: what they cost from each date, and a new one")

A new rate applies from its date, so a raise doesn't change what last year cost. Time before an agent's first rate is costed at that first rate. A rate on a date that already has one replaces it. The red cross takes a rate away, and their time is then costed at the rate before it. An agent who leaves keeps their rates under **Archived**, so their time in earlier periods is still costed.

### The company default {#labor-default}

**Default Labor Cost**, in the menu beside **New User**, is the cost per hour of any agent with no rate of their own - a blended figure for your team, say. Leave it empty and their time costs nothing in Client Profitability, which then says how many hours weren't costed.

## When someone leaves

- **Disable** stops them signing in, and keeps everything as it is - for someone on leave.
- **Archive** is for good. They're signed out and can't sign in, their password, passkeys and copy of the credential vault key are wiped, and you hand their open tickets to someone else - or leave them unassigned. Everything they did stays, under their name.

> [!WARNING]
> If an agent's account may have been compromised, use **Incident Response** in the menu beside **New User**. It resets the password of every other agent, shows you the new passwords once to give out by phone, forgets every remembered browser, and disconnects every browser with the [browser add-on](/documentation/browser-add-on). Client portal logins are left alone. Change your own password first. It needs your credentials open, as each agent's new copy of the vault key comes from yours - if they're locked, nobody is reset until you sign out and back in.

## Browsers with the add-on {#browsers}

**Admin > Users > Browser Add-on** lists every browser your agents have connected with the [browser add-on](/documentation/browser-add-on), which fills in clients' logins: whose it is, the browser, the add-on's version, and when and from where it was last used. **Older** beside a version means ITFlow has a newer one, which the add-on offers them.

![The Browser Add-on list, with each agent's browsers, the add-on's version and when each was last used](adm-browser-addons.webp "Every connected browser, last used first")

Click **Disconnect** for a lost laptop, or a browser nobody uses. Its add-on can't open anything from then on. To disconnect several, tick them and use **Bulk Action > Disconnect**. Each agent is emailed, and can connect again with their ITFlow password - so if someone else may have that, [set a new one](#new-password) instead, which disconnects their browsers too.

## API / service accounts {#service-accounts}

An [API key](/admin/api-keys) acts as one of your agents, so a key for your RMM or a sync needs a login of its own - which would otherwise show up in the calendar, every assign picker and the reports as if it were a person. Mark that login as an API / service account:

1. Open the user, or make one with **New User** - with **Set a password now**, as a service account isn't invited.
2. On the **Sign in** tab, turn on **API / service account**, and save.

![The API / service account switch](adm-user-service-account.webp "API / service account, on the Sign in tab of a user")

It keeps its role, so its API keys work just as before, with the same access. But:

- it's left out of the agent lists and pickers - the calendar, assigning tickets, projects and contracts, the reports and the rest
- it gets no notifications, and isn't one of the admins that alerts go to
- it can't sign in to ITFlow in a browser - with a session open already, it's signed out

Service accounts have a tab of their own, **API accounts**, and are left out of the others - but not out of **Archived**, so one can be found and restored. An **API** badge marks them.

A service account doesn't take a seat if your ITFlow has a limit on agents - nobody signs in as it - so you can add one, enable one or restore one when every seat is taken. Turn the switch off to make it an ordinary agent again; that takes a seat, so there has to be one free.

![API accounts](adm-users-api-accounts.webp "Users: the API accounts tab")

## Client portal logins {#client-portal}

The **Client portal** tab lists every contact who can sign in to the client portal, at all your clients - the place to check who has access, and to help one of them without finding their client first. The number on the tab is how many can sign in.

![The Client portal tab](adm-users-portal.webp "Client portal: every contact with a portal login, their client, how they sign in and when they last did")

Each row shows the contact, their **Client**, how they **Sign in** - with a **Password** or only through an **Identity provider**, and whether two-step sign-in is on - and when they **Last signed in** and from where. Search by name, email or client, and click a heading to sort by it.

Two pickers beside the search narrow the list:

- the **client** - one client's logins
- how they sign in - **Can sign in** (everyone with access, as it opens), **Password**, **Identity provider**, **No two-step**, **Never signed in** or **Access off**

**Never signed in** finds the invites nobody took up, and **No two-step** the people who sign in with a password alone. **Access off** lists the logins that can't be used, and says why: their access was turned off, their contact is archived, or their client is.

From a row's menu:

- **Open Contact** goes to their contact page, and **View the Portal as Them** opens the portal as they see it, read only.
- **Audit Log** shows their sign-ins and what they did.
- **Email a Password Link** sends them a link to choose a new password, good for an hour. Their password stays as it is until they use it. For someone who has never signed in, **Send the Invite Again** sends their invite. No link goes to someone whose password isn't kept in ITFlow - their mail server checks it, or an [identity provider](/admin/identity-providers#required) is required for their domain - and you're told how they sign in instead.
- **Turn Off Two-step Sign-in** is for a lost or replaced phone. They sign in with their password alone until they set it up again, and are emailed that it was turned off. Their passkeys are removed too.
- **Forget Remembered Browsers** makes every browser ask for their code again.
- **Turn Off Portal Access** signs them out on their next click, and they can't sign in. Their contact stays as it is.

![A portal login's menu](adm-users-portal-menu.webp "A row's menu: open the contact, email a password link, turn off two-step sign-in, or turn their access off")

Tick several and use **Bulk Action** to email password links, turn off two-step sign-in, or turn off access for all of them. The actions that send an email show once [Mail](/admin/mail) is set up.

To turn someone's access back on, show **Access off** and use **Turn On Portal Access** in their row's menu: pick how they sign in, and whether to email them how. The password they had still works. A login whose contact or client is archived stays off until that's restored.

You never set a password for a contact here - they choose their own from the emailed link. New portal logins aren't made here either: give a contact access from their own page, as in [Giving contacts access](/portal/access).

> [!NOTE]
> If the **Client portal** module is switched off in [Settings > Modules](/admin/settings#modules), the tab says so - nobody listed can sign in until it's back on.

## Sign-ins

**Admin > Logs > Sign-ins** shows who signs in and from where: each agent and portal contact with their last sign-in, how many sign-ins and failed ones, and how many addresses they've used. **People** and **IP Addresses**, beside the search, switch between the two, with how many of each: **IP Addresses** shows each address, the accounts it tried, and whether it's being turned away now.

![Sign-ins](adm-sign-ins.webp "Sign-ins: who signs in, from where, and the failures")

Click one to see its sign-ins in the audit log. Admins are told about a run of failed sign-ins - see [Security](/admin/security#failed-sign-ins).
