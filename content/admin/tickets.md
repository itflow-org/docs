---
title: Tickets, statuses and SLAs
description: How tickets and projects are numbered, how tickets are made from email and texts, billed and closed; email rules that route or set aside an address's email; your own ticket statuses; and SLA targets with business hours and holidays.
where: Admin > Settings > Tickets, Admin > Settings > Tickets > Email Rules, Admin > Settings > Tickets > Statuses, Admin > Settings > Tickets > SLAs
access: Admins
---

## Ticket settings

**Admin > Settings > Tickets** sets how tickets work for everyone. Its tabs are **Tickets**, **Statuses**, **SLAs** and **Email Rules** - each below.

![Ticket settings](adm-ticket-settings.webp "Ticket settings: numbering, email to ticket, who hears about new tickets, how a ticket is worked, and projects")

- **Numbering** - the **Prefix**, such as `TCK-`, and the **Next number**.
- **Emails about a ticket** - see [below](#emails-about-a-ticket).
- **New tickets** - **Email new tickets to** a team mailbox or list, so someone always sees them come in. It gets a client's reply on a ticket nobody is assigned too - with none set, the admins get those in the bell. It can't be the mailbox ITFlow reads tickets from - each notice would come back as an email and raise another ticket. **Triage new tickets with AI** gives tickets from email, the portal and the API a category and priority as they arrive - see [AI](/admin/ai).
- **Working a ticket**:
  - **Assign an unassigned ticket to the first agent to reply** - on, a technician who replies to a ticket nobody has - with a public note, an email reply or a text reply - is assigned it, just as **Assign to Me** would. An internal note doesn't assign it, and a ticket that's already assigned keeps its technician. Switch it off if, say, someone answers new tickets before handing them on.
  - **New tickets are billable** - with invoicing on. How the time is billed is in [Invoices and billing](/admin/billing#billing-time). Whether a ticket's timer runs from opening it is each agent's own, in their [preferences](/getting-started/account#preferences).
  - **Close resolved tickets after** so many hours. A resolved ticket waits for the client to say it isn't fixed, then closes itself overnight. 72 hours is three days.
- **Projects** - the project **Prefix**, such as `PRJ-`, and **Next number**, and **Keep project tickets apart** - see [Projects](/service-desk/projects#apart).

What the emails about a ticket say - among them the **Ticket assigned** message, sent when a ticket moves into a status that [counts as the first response](#first-response), and **Resolved - no response**, for a client who never answered - is in [Mail > Previews](/admin/mail#wording), with **Edit Wording** on each.

### Email to ticket {#email-to-ticket}

Switch on **Turn emails into tickets**, and an email to your support mailbox becomes a ticket, and a reply goes onto its ticket. The mailbox is set up in [Mail](/admin/mail#receiving).

Email from a contact is theirs whichever of their addresses it comes from - their **Email** or their [alternate email](/clients/contacts#alternate-email). Email from someone who isn't a contact, at a domain no client has, is left in the mailbox's inbox, flagged, and ITFlow doesn't look at it again - so a mailbox you also use for other email keeps it - [Mail](/admin/mail#shared-mailbox) says what ITFlow takes from one and what it leaves. To have ITFlow take one after all - once you've made its sender a contact, say - clear its flag in the mailbox, and mark it unread if it's been read. Switch on **From unknown senders too** and it's a ticket with no client instead. Email ITFlow takes but can't make a ticket from waits in [Unprocessed Email](/service-desk/unprocessed-email) for your team to sort. Their "we have your email" goes without their own subject or a link to the ticket - "[TCK-123] We have your email" - as anyone can send an email that says it's from someone else, and the answer carried their words to that person. A website form's visitor is answered, not the website - see [Website forms](/admin/mail#reply-to). An email with no sender address at all is a ticket with no client too, saying so, with nobody answered or copied in. An email whose [sender checks](/admin/mail#sender-checks) failed gets no answer at all. Bounces, out-of-office replies and email from systems and lists are handled as [Mail](/admin/mail#automatic-email) says, whichever it is. [Email rules](#email-rules) can set an address's or a domain's email aside, or send its new tickets to the client you pick, set up as you say.

A technician's own email - not a forward, nor one whose subject says it is (**Fwd:**, **FW:**) - is from their [contact on your own company's client record](/admin/users#contact) when they have one, whichever address they wrote from: a ticket on that record, as them, never billable. Without one, it's from their address, as anyone's is.

#### Forwarding a client's email {#forwarded-email}

A client emailed one of your technicians instead of support? The technician forwards it to the support mailbox, and the ticket is the client's: from the person who sent it, with its subject and their email as its details. Whatever the technician wrote above it - "She called about this too" - is their internal note on the ticket, and its history says who forwarded it. The client gets the usual "we have your email", and the ticket is assigned as any new ticket is.

The ticket's subject is the one it was forwarded with, without the **Fwd:** - so when the client's says nothing useful ("hey", "quick question"), write your own over it as you forward. Keep the **Fwd:** or **FW:** at the start: in Outlook, it's how a forward is told from a reply.

The other people the client sent it to or copied in are the ticket's CCs, as they would be if the client had emailed support - so your replies reach them too - and the ticket's history says who was added. Outlook sometimes shows someone by their name alone, without their email address: they're added when one of the client's contacts has that name, and only one. Your own team, and addresses at your own domain, never are.

The person who sent it is found the way they would be if they had emailed support themselves - a contact, or someone at a client's domain, who is added as a contact saying who forwarded their email. Anyone else - a new client, a supplier, an email that looks like phishing - is a ticket with no client for your team to sort, even with **From unknown senders too** off. They aren't sent anything or copied in until someone gives the ticket a contact, and nobody else on their email is copied in.

Forward it as you usually would - from Gmail, Outlook (on the desktop, on the web or the new Outlook), Apple Mail or Thunderbird, in English or the usual European languages, or attached to your email (Outlook's **Forward as Attachment**). A few things are still the technician's own email, as before:

- an email with a ticket number in its subject - their note on that ticket
- a reply that quotes the client's email, with support copied in - Outlook's replies look like its forwards, so only a subject starting **FW:** or **Fwd:** counts
- a colleague's email they forward - from your own domain or another technician
- an email that says it's from a technician but failed its [sender checks](/admin/mail#sender-checks) - anyone can put a technician's address on an email

It used to be a ticket for your own company, or for a client the technician is a contact of, or left in the inbox.

A forward that became the technician's own ticket instead of the client's? Forward from the address they sign in to ITFlow with - an alias, or a shared mailbox they send as, isn't one of your technicians. **Try an Email** in **Admin > Settings > Ticket**, with the address they forwarded from, answers *From one of your agents?* and says why not. The [app logs](/admin/logs#app-logs) say why for each email whose subject says it's forwarded but wasn't read as one - including when ITFlow found no forwarded email in it that it could read.

#### Email rules {#email-rules}

**Admin > Settings > Tickets > Email Rules** - also linked from **Email to ticket** - lists what the mailbox does with email from an address or a domain: a rule that **sets its email aside**, or one that **routes** its new tickets to a client. **All** lists them together, and **Route** and **Set aside** one kind. Each shows its sender, what happens to its email, how many emails or tickets it has matched and when it last did, and who added it. Search finds a rule by any part of it, and the headings sort the list. **New Rule** makes a routing rule, and the arrow beside it either kind.

![Email rules](adm-email-rules.webp "Email Rules: each address or domain, whether its email is routed or set aside, and how often it has matched")

#### Set an address's email aside {#ignored-senders}

Some email should never be a ticket: a supplier's newsletter, cold sales email, an old system still sending alerts nobody reads. A rule that sets email aside takes it away entirely. There's no ticket, no reply on a ticket, no "we have your email" and nothing waiting in Unprocessed Email. The email is moved to the mailbox's **ITFlow** folder like the rest, so it's still there if you need it.

Pick **Set Their Email Aside** under the arrow beside **New Rule**, and type an address, or a domain - `brightdeals.example` or `@brightdeals.example`. A domain takes its subdomains too, so `brightdeals.example` covers `mail.brightdeals.example`, but not a different domain that happens to end the same way, such as `notbrightdeals.example`. **Why** is a note for your team. Each one's **⋮** has **Edit** and **Stop Ignoring**.

You can ignore a contact's address, or a domain a client has - a client's old system, say - but the window warns you, and so does saving it - how many contacts' email it takes, and which client's domain it is. Those contacts' new tickets and replies by email are set aside too.

Two things get through anyway:

- A mail server's bounce is still read, so contacts are still marked [Email bounced](/clients/contacts#bounced).
- An email your team sorts from [Unprocessed Email](/service-desk/unprocessed-email) with **Make a Ticket** or **Add to a Ticket** goes where they said. **Try Again** takes it as a new email would be, so an ignored sender's is set aside and listed under **Sorted**.

Each email set aside is noted in the [app logs](/admin/logs#app-logs), with who it was from.

#### Route an address's tickets {#email-routing}

Some email is about a client but doesn't come from one: a backup service's reports, a monitoring system's alerts, a firewall emailing from its own address. A routing rule sends the new tickets from an address or a domain where you say.

Click **New Rule** and type an address - `noreply@backupvault.example` - or a domain, which takes its subdomains too. To route only some of its email, add words its subject has under **Subject has**: `Backup failed`, in any case. Then pick what the ticket gets:

- **Client** - the ticket is theirs, even when the sender is another client's contact or at another client's domain. Leave it as it is to find the client from the sender, as for any email.
- **Contact** - the client's contact for the ticket. Left as it is, it's the sender when they're one of that client's contacts, and nobody otherwise.
- **Category**, **Priority** and **Assign to**. The agent is told, as when a ticket is assigned by hand, and the ticket starts **Open**.
- **Ticket template** - its tasks, tags and due time go on the ticket, and its category, priority and agent where the rule leaves them.

**Why** is a note for your team.

![A routing rule](adm-email-routing-rule.webp "A routing rule: the address and subject words it takes, and the client, contact, category, priority, agent and template it gives the ticket")

A rule takes its email even with **From unknown senders too** off. The sender is only answered and copied in when they're the ticket's contact - a backup service's address isn't sent "we have your email", or every reply after it. Nobody at the client is emailed about a ticket their contact didn't send, either: the client hears about it when your team replies. Two emails with almost the same subject in a week are two tickets, linked as related, unless the sender is the ticket's contact.

When more than one rule takes an email, the most exact one routes it: an address before a domain, a subdomain before its domain, and a rule with subject words before one without - so `Backup failed` from the backup service can go to an agent at High priority while its other reports come in at Low. A few things come first, as before:

- a reply to one of a ticket's emails, or an email with a ticket number in its subject, goes on that ticket
- email a rule [sets aside](#ignored-senders) is set aside - saving a routing rule for it says so
- an out-of-office reply is never routed

Saving a rule warns you when it takes the email of other clients' contacts, or another client's domain - their new tickets by email will go to the rule's client instead. A rule whose client, contact, category, agent or template is archived says so in the list and skips that part until you fix it - the ticket is still made, and the [app logs](/admin/logs#app-logs) say why. Each one's **⋮** has **Edit** and **Delete**. A forwarded email is routed by who first sent it - see [Forwarding a client's email](#forwarded-email).

#### Try an email {#try-an-email}

To see what an email would become before anyone sends one, click **Try an Email**. Type who it's **From** and its **Subject** - a reply to one of your emails has the ticket number in brackets, like `[TCK-123]` - and switch on **It's an automatic reply** for an out-of-office answer. **Try It** goes through what the mailbox asks, in order, and says where it ends up:

- email from one of ITFlow's own addresses is never a ticket - ITFlow's own email come back is moved to the ITFlow folder, and anything else from them is left in the inbox unless unknown senders are let in
- a bounce from a mail server - such as `MAILER-DAEMON@` - is read as one: never a ticket, whatever the settings - and left in the inbox when it isn't about ITFlow's email and unknown senders are off
- a rule that [sets email aside](#ignored-senders) - set aside, saying which address or domain it matched
- a reply to one of a ticket's emails, by its headers - a reply on that ticket, whatever its subject. The one exception: when that ticket is closed and the subject has the number of another of the same client's tickets that's still open, it goes on that one - the client answered in an old email chain about the newer ticket. An email typed in here has no headers, so this step only says so
- a ticket number in the subject, with the prefix that ticket was given - a reply on that ticket: the client's reply from its contact, another of the client's contacts or a CC, a technician's own note, a note from the vendor from a [CC at the vendor](/service-desk/working-a-ticket#vendor-cc) or anyone at the vendor's domain, or a note with a warning from [a stranger](/service-desk/working-a-ticket#stranger), which doesn't reopen it. A closed ticket isn't reopened - the email is kept on it as a note, and a contact or CC is told.
- the vendor's ticket number - a ticket's **Their ticket** - in the subject of an email from that vendor's domain: a note from the vendor on that ticket. Not a forged one
- a technician's address - a client's email they [forward](#forwarded-email) is read as from the client. Only an email can show what was forwarded, so this step just says so and carries on
- a [routing rule](#email-routing) - which one, and the client and set-up it gives the ticket. Routed to a client, the ticket is that client's, saying who is emailed about it
- an out-of-office or other automatic reply - one with a ticket number is a note on that ticket (above); one that answers no ticket is set aside, and a stranger's is left in the inbox, with unknown senders off, unless it answers an email ITFlow sent
- the same subject as an open ticket of theirs from the last week - a reply on that ticket from its contact or a CC, and from anyone else at the client a ticket of its own, linked to it as related
- a contact's address - a new ticket for their client; at more than one client, it says which it goes to and why
- an address at a client's domain - a new contact, and their ticket
- anyone else - a ticket with no client, when unknown senders are let in, or left in the inbox, flagged

![Trying an email](adm-ticket-mail-try.webp "Try an email: each step the mailbox takes, and where the email ends up")

Nothing is made or sent - it uses your saved settings and the contacts, domains and tickets you have now. From the reply by headers on, it asks the very questions the mailbox asks, in the same code, so what it shows is what happens.

### Emails about a ticket {#emails-about-a-ticket}

Every email to a client about a ticket has the same subject, from the first to the last: its number in brackets, then its subject - `[TCK-123] Printer offline`. Each carries the headers mail programs keep a conversation together by, so the client sees one conversation, and a reply finds its ticket by them even when its subject was changed.

- **Email clients about their tickets** - the contact and CCs - not the [CCs at the vendor](/service-desk/working-a-ticket#vendor-cc) - hear when a ticket is raised for them, scheduled, resolved and closed - not one they raise in the portal themselves, as they have it in front of them - and colleagues when one is raised at their company. Off, they still get the replies your agents send.
- **One email, with the CCs copied in** - on to start with: an email about a ticket goes to its contact, with the CCs and the colleagues who asked for every update copied in. Everyone sees who else has it, and a reply to all reaches them all. Off, each gets an email of their own, as before.
- **Pass a client's reply on to the CCs** - on to start with: when the client replies by email, text or in the portal, the people an agent's reply would go to get it too, with its files - not whoever it was already to or copied to, and never a [CC at the vendor](/service-desk/working-a-ticket#vendor-cc). By email, only a reply to one of the ticket's emails is passed on: anyone can put a ticket number in a subject, and a forged email would go on to them from your own mailbox.

When ticket emails are sent from another address than the mailbox ITFlow reads - a no-reply address, say, or one that isn't delivered to it - they ask for replies at that mailbox (Reply-To), so a client's reply isn't lost on an address nobody reads.

### Text to ticket {#text-to-ticket}

Once [text messaging](/admin/text-messaging) is set up, a text from one of your contacts - from their mobile or phone number - opens a ticket for them. What they text next goes on it as their reply, with any photos attached, and opens it again if it was resolved. A text about a ticket that's being texted on goes on that ticket for two weeks after the last text, while it's open.

- **Turn texts into tickets** - on to start with. Off, every text waits in [Texts](/service-desk/texts) for an agent. STOP, START and HELP are still answered.
- **From unknown numbers too** - a text from a number that isn't a contact's opens a ticket with no client. Off, those wait in Texts, where an agent opens a ticket from one. Verification codes and spam wait there either way.

The first text of a new ticket is answered with its number, so they know it landed and that replying adds to it. With texting set to [Receive only](/admin/text-messaging#receive-only), texts come in just the same, but nothing is texted back - not the ticket number, and no answer to STOP, START or HELP.

### Quick tickets {#quick-tickets}

The **+** in the top bar opens [Quick ticket](/service-desk/new-ticket#quick-ticket), for a call or a walk-up - for everyone who can make tickets.

A quick ticket starts as one from New Ticket does: assigned to whoever makes it, New, Medium priority, no category, billable as **New tickets are billable** says, on the client's primary contact, and the contact is emailed that it was opened when emails to clients are on. The window shows the contact's open tickets, so the same problem isn't raised twice, and can change who has it and the priority. Its timer runs from when the agent clicks **Create**.

## Ticket statuses

Tickets move through **New**, **Open**, **On Hold**, **Resolved** and **Closed**. Under **Admin > Settings > Tickets > Statuses** you can add your own between them - "Waiting on Vendor", "Scheduled", "Parts on Order".

![Ticket statuses](adm-statuses.webp "Ticket statuses: the built-in ones and your own, with their tickets, SLA clock and what a client's reply does")

Each status shows as its badge, with what it's for, how many tickets are in it (click to see them), whether the SLA clock runs or pauses in it, and what a client's reply does. Drag the statuses into the order the status pickers and the ticket board show them in, or use **Move Up** and **Move Down** on a status's menu.

ITFlow's five are marked **Built in**. They keep their names and stay switched on, and their SLA clock is fixed - their window says what each does and when ITFlow sets it. Their colour and description can change, and so can where a client's reply moves a ticket in one - back to Open, or a status of your own - though a reply never leaves it where it is. A closed ticket can't be replied to.

### Add or change a status

Click **New Status**, or **Edit** on a status's menu.

![The window for the Scheduled status](adm-status-form.webp "A status: its badge, then what it does - its SLA clock, what a client's reply does and whether it counts as the first response")

On **Details**:

- **Name**, and a **Description** that shows when someone points at the status - in the pickers, on the board and on tickets.
- **Color** - pick a swatch or any colour. **Looks like** shows the badge; its text turns dark or white, whichever reads on the colour.
On **What it does**:

- **SLA resolution clock** - **Keeps running**, or paused. A ticket in a paused status never warns or breaches on resolution; the time already spent is kept, and the deadline moves out when the ticket comes back. Pause it for statuses where you're waiting on someone else. The response clock always runs.
- **When the client replies** - **Move it back to Open**, as a reply always has, **Leave it in this status**, or **Move it to** another status. Leave it for a status like Scheduled, where "thanks, see you then" shouldn't put the ticket back in the queue. Move it to a status such as "Client responded" - set on Open and On Hold too - and the tickets with a new answer from the client stand out on the list and the board. It's the same by email, in the portal or by text, and whoever the ticket is assigned to is told either way. If the status it moves to is switched off, the reply moves the ticket back to Open.
- **Counts as the first response** - see below. Not for New, Resolved or Closed.

### A status that counts as the first response {#first-response}

Usually only a reply the client sees answers a ticket and meets the SLA's [response target](#slas). A status can count too - an "Assigned" status, say, that your team moves a ticket into as they pick it up:

- **Yes - without an email** - moving a ticket into it counts as the first response, and nothing is sent.
- **Yes - after emailing the client that it is assigned** - the contact and CCs are emailed the **Ticket assigned** message from [Mail > Previews](/admin/mail#wording) first, and it's kept on the ticket as a public note. If nobody could be emailed - no address, no mail set up, or client emails off - it doesn't count, and the ticket's history says so.

It counts once, for a ticket nobody has answered yet, when an agent moves it into the status: setting the status by hand or in a reply, or assigning a new ticket, which moves it to Open. A client's own reply moving a ticket never counts.

### Switch off or delete a status

**Switch Off** takes a status out of the pickers and off the board, but keeps it. Its tickets can be moved to another status first, or left where they are. With none moved, **Undo** on the message switches it back on. Switch it on again later from **Switched off**, beside the search.

**Delete** moves its tickets to the status you pick first. Each ticket's history says so, and its SLA clock follows the new status. Canned responses that set the deleted status leave the status as it is instead.

## SLAs

An SLA sets how long there is to first reply to a ticket and, if you like, how long to resolve it. SLAs are optional: with none, tickets have no targets and nothing else about them changes. **Admin > Settings > Tickets > SLAs** lists your SLAs, with the default for each priority and your business hours beside them.

![SLAs](adm-sla.webp "SLAs: each SLA's targets and what uses it, with the default for each priority and your business hours beside the list")

Each SLA shows its **Response** and **Resolution** targets, the priorities it's the default for, and what uses it: open tickets, contracts and contract templates. Search the list, click a heading to sort by it, and use **Archived**, the box button beside the search, for the archived SLAs. The other two tabs are your [closure days](#closure-days).

Targets are business time: a clock only runs in your business hours. So the list says what each target comes to. With a 9 to 5 day, a 4-hour target given at 4 PM runs out at noon on the next business day, and a 48-hour target is **6 business days** - shown with the 48 hours under it. With no business days picked, the clocks run around the clock and 48 hours is two days.

**On tickets now**, under the list, counts the open tickets with an SLA, those close to a target and those that have missed one. Click either of the last two to see the tickets. The **SLA Performance** [report](/finance/reports) and its **By Client** tab, on the menu beside **New SLA**, show how often targets were met.

On a ticket, the SLA shows how long is left to respond and to resolve. See [Working a ticket](/service-desk/working-a-ticket#slas).

### Add or change an SLA

Click **New SLA**, or an SLA's name.

![The window for Standard Support](adm-sla-form.webp "An SLA: its name, and how long there is to reply and to resolve, in hours and minutes")

- **Name** and **Description** - "Standard Support", "Critical Response".
- **Response target** - how long there is to first reply to a new ticket, in hours and minutes.
- **Resolution target** - how long there is to resolve it. Leave it empty for an SLA that only times the first reply. It can't be shorter than the response target.

The window says what a day's worth comes to with your hours: with an 8-hour business day, 24 hours is 3 business days, so for two business days give 16 hours. Saving a change works the targets out again on every ticket with the SLA that isn't closed yet.

**Archive**, on an SLA's menu, takes it out of use: new tickets don't get it, and tickets that have it keep their targets. A priority it was the default for gets no SLA until you pick another, and tickets under a contract that gave it get your default for their priority instead. **Undo** on the message after puts it back; later, **Restore** it from the **Archived** tab. An SLA can't be deleted.

### Default SLA by priority {#default-slas}

Pick the SLA for **Low**, **Medium**, **High** and **Urgent** tickets - or **No SLA** - and click **Save**. A client has no SLAs of its own: a new ticket gets the SLA its client's [contract](/billing/contracts#in-force) sets for its priority, and the default for a priority the contract leaves empty, or when the client has no contract in force. Saving looks again at every ticket that isn't closed yet.

### Business hours and alerts {#business-hours}

- **Business days** and **Business hours** - the days you work, and when the day starts and ends, in your company's time zone. SLA clocks only run then. Pick no days for cover around the clock.
- **Also email warnings to** - a shared address that gets every warning and missed target as well. A ticket's agent is warned when 75% of a target is gone, and told again if it's missed, in ITFlow and by email.

Saving works the targets out again on tickets that aren't closed yet. The warnings are sent by [cron](/admin/maintenance#cron), and the card says so if it isn't running. These are also the hours a contract's [after-hours rate](/billing/contracts#in-force) goes by, and that a ticket [waiting on its vendor](/service-desk/working-a-ticket#vendor-wait) counts the vendor's time in.

### Holidays and closure days {#closure-days}

The **Closure days** tab lists the days the office is shut - public holidays, or any other day. No SLA clock runs on a closure day, the same as a day outside your business days.

![Closure days](adm-sla-days.webp "Closure days: each with its date and how far off it is")

- **New Closure Day** adds one: its **Date**, and a **Name** for it.
- **Add US Holidays**, on the menu beside it, adds the eleven US federal holidays for the year you pick, each on the day it's observed. The window says how many of each year's are already in, and a day already on the list is left as it is.
- The bin removes a day, after asking.

Search by name, date, month or day of the week, and click a heading to sort. A day that falls on one you're shut anyway says so. Days gone by move to **Past closure days**. Adding or removing a day works the targets out again on tickets that aren't closed yet. With [timesheets](/admin/timesheets#closure-days) on, a closure day is filled in on timesheets too, with each person's normal hours.
