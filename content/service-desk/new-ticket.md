---
title: Raising a ticket
description: Tickets come in by email and from the client portal, or you raise them yourself - from scratch or from a template that sets the whole ticket up.
where: Support > Tickets > New Ticket
---

Tickets reach ITFlow in several ways:

- **By email** - when your admin has set up email to ticket, an email to your support address becomes a ticket, and replies to ticket emails land on their ticket. See [Mail](/admin/mail). A client emailed you instead? [Forward it to support](/admin/tickets#forwarded-email) - the ticket is theirs, with what you wrote above it as your note, and the people they sent it to or copied in as its CCs.
- **From the client portal** - clients raise their own tickets, or fill in a request form. See [Tickets and requests](/portal/tickets).
- **On a schedule** - recurring tickets raise themselves. See [Recurring tickets](/service-desk/recurring-tickets).
- **From a project** - a project template raises its tickets. See [Projects](/service-desk/projects).
- **By you** - for a phone call, something you spotted, or work you're planning. For a call, [Quick ticket](#quick-ticket) is the fastest way. Your own work - no client - is an [internal ticket](#internal).

## Raise a ticket

1. Click **New Ticket** - on the tickets list, a client's page, or the page of an asset, contact, location, vendor or service, which fills in what it can for you.
2. On **Details**:
   - Pick the **Client** and the **Contact** it's for. If they already have open tickets, ITFlow lists them, so you can add to one of those instead if it's the same problem. Someone who isn't a contact yet? The **+** beside **Contact** opens **New Contact** over the ticket - save them and they are picked, with what you had typed into the ticket kept. The **+** beside **Site** and **Vendor** on **Related** does the same.
   - Pick a **Template** if one fits (see below).
   - Type the **Subject** and the details.
   - Set the **Priority**, the **Category** and who to **Assign to**.
3. On **Planning**, if it needs any of these:
   - A **Due** date.
   - The **Status** it starts in, if not the usual - it's New, or Open once it's assigned.
   - To book the work now, the **Schedule** date and time, how long it takes, and **Remote** or **Onsite**. Leave it empty to book it later from the ticket.
   - **Tags**, and **Mark Billable** if the client pays for this work.
4. On **Related**, pick the **Assets** it's about - one or several - the **People** it's about, such as a new starter or everyone an outage hit, who aren't emailed (see [People on a ticket](/service-desk/working-a-ticket#people)), the **Site**, a **Project** - one of theirs, or an internal one for work across clients - and its **Phase** when it has [phases](/service-desk/projects#phases), and a **Vendor** with **Their reference** if a vendor is involved. Add anyone else to **CC** - people copied in on every email about the ticket.
5. On **Tasks**, add the steps to work through.
6. Click **Create**.

### Internal tickets {#internal}

For your own work - renewing your certificate, a new starter on your team, cleaning up the rack - pick **Internal**, first in the **Client** list. An internal ticket has no client, so no contact, assets or site, and it's never billable - those fields go, and a line under **Client** says so. It can have one of your own vendors (one with no client) and an [internal project](/service-desk/projects).

![New Ticket with Internal picked](sd-ticket-internal-new.webp "New Ticket with Internal picked: no contact, and a line saying what it means")

The ticket says **Internal** where a client's name would be, and the **Time** row of its Details says **Internal - not billed**. **Copy as a New Ticket** on one starts as Internal too. A [recurring ticket](/service-desk/recurring-tickets) can be internal, and an internal project's template raises internal tickets.

Tickets on [your own company's client record](/clients/clients#your-company) are your own work too. They keep their contact, assets and site, but they're never billable - **Mark Billable** goes when you pick that client - and **Internal** on the tickets list shows them with the internal ones. That record's own **Tickets** lists the internal ones too.

A ticket from someone who isn't a client yet - an email or a text from an unknown sender - isn't internal: it says **No client**, with **Pick a Client** beside it. See [Move to Another Client](/service-desk/working-a-ticket#merge-move-and-delete).

The first asset you pick fills in the person it's assigned to and its site, unless you've picked those yourself. Opened from an asset's page, **New Ticket** starts with that asset.

![The New Ticket window](sd-new-ticket.webp "New Ticket: who it's for, what it's about and who's on it. Open tickets for the contact show at the top.")

The contact gets an email saying their ticket is raised, when client emails are on, and the technician you assigned it to is told. Work you scheduled is booked as it is from the ticket's **Schedule** window: the technician, and the contact and CCs when client emails are on, get the time with a calendar invite - see [Book a visit or a call](/service-desk/working-a-ticket#book-a-visit-or-a-call).

To raise one like a ticket you already have - the same job for another client, say - use **Copy as a New Ticket** in that ticket's **⋮** menu. **New Ticket** opens filled in from it. See [Copy a ticket or apply a template](/service-desk/working-a-ticket#copy).

## Quick ticket {#quick-ticket}

For a call, or someone at your desk, click **+** in the top bar - it's there on every page. **Quick Ticket** asks only for what you need while they're talking.

1. Pick the **Client** - on a client's page, it starts on that client - and the **Contact**. It starts on the client's primary contact. To find someone else, type their name, email address or phone number.
2. If the contact already has open tickets, they're listed, with who has each one. If it's the same problem, click **Work on This One** to go to that ticket instead, with its timer running.
3. Type **What is the issue?**, and any **More detail**.
4. Set the **Priority**, and leave **Assign it to** on to give it to the person shown - usually you.
5. Click **Create**.

![The Quick ticket window](sd-quick-ticket.webp "Quick ticket: the client, the contact and their open tickets, and the issue")

The ticket opens with its timer already running, ready for your notes. Started the call on the stopwatch before you knew it needed a ticket? Click **New Ticket** under the [timer without a ticket](/service-desk/working-a-ticket#call-timer), and the new ticket's timer carries on from it. It starts as one from New Ticket does - New, no category, billable as new tickets are, and the contact emailed that it was opened. See [Ticket settings](/admin/tickets#quick-tickets).

## Start from a template

A ticket template sets up a whole ticket for a job you do often: the subject and details, the tasks, the category, priority, who it goes to, when it's due, its tags and whether it's billable. Your admin makes them in [Ticket and project templates](/admin/ticket-templates).

Click **Template** and pick one. The list says what each template sets up and how many tasks it has. Picking it fills in the form, so you see the ticket before it's made and can change anything.

![The template picker listing templates with their tasks, fill-ins, priority, category and due time](sd-template-picker.webp "The template picker says what each template sets up")

### Placeholders

Words in square brackets are filled in when the ticket is made:

| Placeholder | Becomes |
|---|---|
| `[Client]`, `[Contact]` | The client's and contact's names |
| `[Asset]`, `[Site]` | The ticket's asset and site |
| `[Agent]` | The technician it's assigned to |
| `[Project]`, `[Ticket]` | Its project and its ticket number |
| `[Date]`, `[Month]`, `[Quarter]`, `[Year]` | When it's raised, such as "November 2026" or "Q4 2026" |

### Fill-ins

Any other word in square brackets - `[Employee Name]`, `[Start Date]` - is a **fill-in**: something the template asks for. When you pick the template, a box for each one appears at the top of the form. Your answers go wherever their name is in the subject, details and tasks.

![The New Ticket window after picking New Hire Onboarding, asking for the employee's name, start date, job title and more](sd-template-fillins.webp "New Hire Onboarding asks for what it needs; each answer goes into the subject, details and tasks")

- A fill-in marked with a red star must be answered.
- Some are dates, some are yes or no, some are a choice from a list.
- Some tasks only apply to one answer. On New Hire Onboarding, "Order the computer" is only kept when **Needs a Computer** is Yes, and "Configure the phone extension and voicemail" when **Needs a Phone Extension** is Yes. Tasks for other answers drop out as you answer.
- Leave one blank if you don't know it yet. It stays in the text as `[Copy Access From]`, and can be answered on the ticket later.

The answers stay on the ticket in its **Fill-ins** card. See [Working a ticket](/service-desk/working-a-ticket#fill-ins).

## Raise the same ticket for many

To raise one ticket each for several clients or assets - a patch round, a quarterly check - tick them on the **Clients** or **Assets** list and use **Bulk Action > Create Tickets** (or **Open Tickets** on the clients list). The window offers templates and asks their fill-ins once, for all of the tickets. On the clients list, each ticket can go to the client's primary contact.
