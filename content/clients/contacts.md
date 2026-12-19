---
title: Contacts
description: The people at your clients - who to call, who pays the bills, who can sign in to the portal, and everything linked to them.
where: Clients > a client > Contacts
---

A contact is a person at a client: the owner, the office manager, the person who rings about the printer. Their contact record holds how to reach them, their role at the client, whether they can use the client portal, and everything linked to them - their computer, their logins, their tickets.

## The contacts list

![A client's contacts list with role tabs, reach details and linked records](cl-contacts.webp "Contacts: role tabs, how to reach each person, and what's linked to them")

The tabs split contacts by role - **Important**, **Billing**, **Technical** and **Portal** (those who can sign in to the client portal) - and **Invites** lists people invited to the portal who haven't joined yet. With every client's contacts together, on **Across Clients > Contacts**, **Primary** lists each client's primary contact. Each row shows:

- the contact's name, title and department, with role labels such as **Primary** and **Billing**, and their tags
- **Reach** - phone with extension, mobile, email and [alternate email](#alternate-email), each with a copy button when you point at it, and **Email bounced** when mail to them has come back - see [Email bounced](#bounced)
- **Location** - the client's sites they work at; the button beside them changes it. Someone who covers several sites works at each of them
- **Linked** - how many assets, logins and licenses they have, and their open tickets

The **⋮** at the end of a row has **New Ticket**, to raise a ticket for them straight from the list, with **Edit**, **Add Note** and **Archive**.

To see the contacts of every client together, use **Across Clients > Contacts** in the top bar.

## Add a contact

1. Open the client and go to **Contacts**, then click **New Contact**.
2. On **Details**, type their **Name**, then their **Title**, **Department / group**, **Works at** - their site, or each office they cover - phone numbers and **Email**, and an **Alternate email** if they write from another address too - see [Alternate email](#alternate-email). ITFlow tells you if another contact already has that email - who, and at which client - here and when you change a contact's email.
3. On **Roles**, switch on what applies:
   - **Primary contact** - the client's main contact. There is one per client, so this takes over from the current one.
   - **Important** - pinned to the top of the contacts list.
   - **Billing** - receives invoices and quotes.
   - **Technical** - who to talk to about the technical side.
   - **Texts** - once texting is set up: they get texts about their tickets, visits and invoices. Only with their say-so - see [Texts to clients](/admin/text-messaging#who-gets-them).
4. On **Access**, set up the client portal if they need it (see below), and a **PIN** to check it's really them when they call.
5. On **Notes**, add notes and tags, and click the picture to add a photo (see [Change a picture](/getting-started/account#picture)). After that, the notes are the **Quick notes** on their page, and Edit's tab is **Photo & Tags**.
6. Click **Create**.

![The New Contact window on its Details tab](cl-contact-form.webp "New Contact: Details, Roles, Access and Notes")

![The Roles tab with Primary contact, Important, Billing and Technical](cl-contact-roles.webp "Roles decide who gets invoices, who is pinned to the top, and who sees what in the portal")

To add many at once - from a Microsoft 365 user export, say - use **Import**, under the arrow beside **New Contact**, with a CSV spreadsheet. **Location** takes the client's sites by name, as many as they work at, separated by commas - added to where they work already. See [Importing from a spreadsheet](/getting-started/importing).

### Alternate email {#alternate-email}

Some people email you from more than one address - a personal one from home, the one they had before a name change, a phone that sends from another account. Put the other address in **Alternate email**, and email from it is theirs:

- A new email from it is a ticket for them, at their client - even with [unknown senders](/admin/tickets#email-to-ticket) left out.
- A reply from it goes on their ticket, as their reply - by the ticket number in its subject, by its conversation, or by its subject when it's almost the same as one of their open tickets.
- The ticket says which address it came from, so you can see it wasn't their usual one.

Everything ITFlow sends them still goes to their **Email** only - "we have your email", your replies, the closed email - and neither address is copied in on their own ticket. To have email go to the other address, make it their **Email**.

Each contact has one alternate email. ITFlow tells you if another contact has it already, as their email or their alternate, and an alternate the same as **Email** isn't kept. It shows on their page, their quick look and in **Reach** on the contacts list, and searching for it finds them. It's in contact exports as **Alternate Email**, and imports take it from a column called **Alternate Email**, **Personal Email**, **Secondary Email** and the like.

### Give a contact client portal access

On the contact's **Access** tab, set **Login**. A contact linked to one of your [agents](/admin/users#contact) has none - they sign in to ITFlow as an agent.

- **With a password** - they sign in to the client portal with their email and a password. Leave **Password** empty and tick **Email them an invite to the portal**, and they get a link to set their own.
- **Only with** an identity provider - they sign in with their Microsoft 365, Google Workspace or Nextcloud account, with no password here. It's offered once your admin has set one up for client contacts - see [Identity providers](/admin/identity-providers).
- **No access** - the default.

What they see in the portal depends on their roles: billing contacts see invoices, technical contacts see devices and documentation, and the primary contact can manage their company's contacts. See [Giving contacts access](/portal/access).

To bring in people who aren't contacts yet, use **Invite to the Portal** on the **New Contact** menu - they fill in their own details when they join. The **Invites** tab lists the invites waiting. See [Invites and signing up](/portal/invites).

## The contact's page

Click a contact's name to open their page.

![A contact's page with Reach, Details and tabs for assets, credentials and tickets](cl-contact.webp "A contact's page: how to reach them, their details, and everything linked to them")

- Along the top: **Call** and **Email**, **New** (a ticket, recurring ticket, meeting, asset, credential, document, file, license or note for them), **Link** (to link a service, file or other record that already exists) and **Edit**.
- **Reach** - their phone numbers, email and alternate email.
- **Details** - the sites they work at - click one to open it - with **Change** to add or take one off, their PIN, whether they can sign in to the portal and when they last did, whether they get [bulk email](#bulk-email), which ticket emails they get, and whether they agreed to texts. **View portal as them** opens the client portal as they see it, read only. **Ask them by text** asks whether texts are all right - a YES turns them on.
- **Quick notes** - notes that save as you click away.
- Tabs for their **Assets**, **Credentials**, **Tickets** - the ones they're the contact on, and those they're one of the [people on](/service-desk/working-a-ticket#people), marked **Linked** - **Calls** (once a [phone system](/admin/phone-systems) is set up), **Recurring** tickets, **Licenses**, **Documents**, **Files**, **Services**, **Notes** and **History**.

> [!TIP]
> Raising a ticket from a contact's page fills in the client and contact for you, and shows if they already have open tickets.

### Email bounced {#bounced}

When an email to a contact bounces back to your ticket mailbox, every contact with that address shows **Email bounced** - on the contacts list, their page and their quick look - and the ticket the email was about gets a note saying so. Point at it to see when, and what the mail server said: the mailbox doesn't exist any more, say, or it's full. It goes when an email comes in from the address - one that passes its [sender checks](/admin/mail#sender-checks) - when you change the address, or with **Clear** on their page once it's been fixed at their end.

### Bulk email and unsubscribing {#bulk-email}

Every email sent with **Email** on the contacts or clients list - bulk email - has an **Unsubscribe** link at its foot, and mail programs show their own Unsubscribe button for it. The link asks first, so a link checker opening it changes nothing, and offers **Subscribe Again** afterwards. Contacts can also untick **News from us** under **Your account** in the [client portal](/portal/access).

Unsubscribing is about the address: every contact with it - at any client - stops getting bulk email and shows **Unsubscribed** on the contacts list and their quick look. Ticket emails, invoices and quotes still go. When someone asks you, use **Unsubscribe** or **Subscribe again** beside **Bulk email** on their page.

## Archive a contact

When someone leaves the client, archive their contact instead of deleting it, so their old tickets still make sense. Archiving takes away their portal access and their billing, technical and important roles.

**Archive** is in the **⋮** menu on the contact's row and on their page. Beside it, **Anonymize & Archive** also wipes their name, email, phone numbers and other personal details, and blanks them out of their tickets - for a person who has asked to be forgotten. It needs full access to clients, and can't be undone.

The primary contact can't be archived. Make someone else the primary contact first.

Archived contacts are under **Archived** on the contacts list, each with **Restore** in its menu - and **Delete**, to take one away for good, with full access to clients. See [Deleting for good](/getting-started/lists#delete).

## Bulk actions

Tick contacts in the list and use **Bulk Action** to **Edit** them - a site they work at, their phone number, department and roles, in one window - or to tag them, email them, or archive them. In **Edit**, each is left as it is unless you fill it in or pick something for it, and **Clear** beside the phone number or department empties it. **Works at** adds the site to wherever each one works already, and **Undo** on the message takes it off again. It's there when you're in one client's contacts, as locations are theirs.

**Email** sends what you write in your email look, from the mailbox you pick, to each address once:

- Contacts marked [Email bounced](#bounced), and those who [unsubscribed](#bulk-email), are left out - the window says how many before you send, and the message after says who was left out and why.
- Under **From**, it says where bounces go. From the mailbox ITFlow reads tickets from - or another at the same domain, when ITFlow signs in to your mail server as that mailbox or not at all - they come back to ITFlow, which marks those contacts **Email bounced**. Sending through Microsoft Graph, they go to the mailbox it's from.
- **Send at** is your own time, as set in [Preferences](/getting-started/account#preferences) - the window says which time zone when it isn't the company's. Leave it empty to send now.
- Bulk email goes after everything else in the [mail queue](/admin/mail#the-mail-queue).
