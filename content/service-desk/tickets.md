---
title: The tickets list
description: Every ticket you're working on, with whose move it is, its SLA and when it's due - as a list or as a board.
where: Support > Tickets
---

**Tickets** lists your tickets, open ones first. It's built to answer one question at a glance: what needs me next?

![The tickets list with views across the top and a row for each ticket](sd-tickets.webp "The tickets list: views along the top, then each ticket with its client, status, priority, technician, due time and latest activity")

## Views

The tabs along the top are the views you'll use most, each with a count:

| View | What it shows |
|---|---|
| **Open** | Every ticket that isn't resolved or closed |
| **Mine** | Open tickets assigned to you, or that you're [helping on](/service-desk/working-a-ticket#helpers) |
| **Mentioned me** | Open tickets with an internal note that [mentions you](/service-desk/working-a-ticket#mention) |
| **Unassigned** | Open tickets nobody has picked up |
| **Needs reply** | Open tickets where the client spoke last, or nobody has replied yet |
| **Waiting** | Open tickets waiting on the client (you replied last) or parked in a status like On Hold |
| **Overdue** | Open tickets past their due date or their SLA |
| **Scheduled** | Tickets booked in for a time |
| **Projects** | Open tickets that are part of a project - only when [project tickets are kept apart](/service-desk/projects#apart), which leaves them out of the other views except **Mine**, **Mentioned me**, **Closed** and **All** |
| **Closed** | Resolved and closed tickets |
| **All** | Everything |

Email the support mailbox took but couldn't make a ticket from waits in [Unprocessed Email](/service-desk/unprocessed-email) - the menu beside **New Ticket** - and the list says when some is waiting.

When the views don't all fit across the screen, the last ones go into **More** - and **More** shows the Overdue count in red, or Unassigned and Needs reply in amber, when one of them is in there.

Beside the search box, pick a technician (**Anyone**) or a client to narrow any view - or **Internal**, for your own work - internal tickets and those on [your own company's client record](/clients/clients#your-company) - or **No client**, for tickets from someone who isn't a client yet. The sliders button opens more filters: **Status**, **Priority**, **Category**, **Project**, **Tags**, **SLA**, **Billing** and when it was **Opened**. Set ones open with the page, and the **×** at the end of the search box takes them all off.

The search box finds tickets by number, subject, client, contact, asset or the vendor's reference.

## Reading a row

- A **blue dot** before the subject means it's your move: the client spoke last, or nobody has replied yet.
- A subject in **bold** means the client has written since you last opened the ticket - a reply from them, or a ticket they raised by email, in the client portal or by text. Opening the ticket, or its quick look, takes the bold away. It's your own: another technician's list goes by what they've opened.
- Under the subject: the ticket number, how long ago it was opened, where it came from (an envelope for email, a globe for the client portal, arrows for a recurring ticket), its category, its asset, when it's scheduled, and how many of its tasks are done.
- **Client / Contact** - who it's for: **Internal** for your own [internal tickets](/service-desk/new-ticket#internal), **No client** for one from someone who isn't a client yet.
- **Status** - with **With client** underneath when you're waiting on them.
- **Priority** and **Assigned** - with **+1**, **+2** after the technician when others are helping, or **Helping** when one of them is you.
- **Due** - when the SLA's next target is due, or **Breached** in red once it's missed. **Paused** shows when the ticket is in a status that stops the SLA clock. A first response that went out late stops showing as **Breached** once it's sent: **Due** then counts down to the resolution target, and the late response is in its hover text and on the ticket. The **SLA** filter's **Response missed** finds those tickets.
- **Activity** - the latest reply: a paper plane when you replied, an arrow when the client did, with who and when. Rest the pointer on it to see what the reply said, without opening the ticket.
- **Billing** - a green **$** for billable, grey for not billable. An internal ticket says **Internal**, and one on your own company's client record **Your company** - they're never billable.

You can change a ticket's status, priority, technician and billable right in the row: click the value and pick another. See [Lists, quick looks and bulk actions](/getting-started/lists#change-it-where-you-see-it).

The **⋮** at the end of a row has **Quick Look**, **Edit** and **Assign to Me**. To open a ticket in a new tab, Ctrl-click (Cmd-click on a Mac) or middle-click its subject.

![A ticket's last reply showing beside its row](sd-tickets-peek.webp "Rest the pointer on Activity to read the last reply")

## It keeps itself up to date

While you have the list open, it checks for changes once a minute. A ticket that has changed - a reply, a new status, someone else picking it up - is updated where it is. When tickets come into the view or leave it, a bar above the list says how many: click **Show** to load the list again. A ticket you've ticked waits for **Show**, so nothing changes under a **Bulk Action**. The counts on the views stay up to date too.

The board doesn't update itself - reload the page.

## The board

Click **Board** at the top right to see the same tickets as cards in columns by status - New, Open, On Hold and so on. Drag a card to another column to change its status. Dragging to Resolved follows the same rules as resolving on the ticket's page.

![The tickets board with columns for each status](sd-board.webp "The board: one column per status, with each ticket's priority, client, SLA, tasks and technician")

### Sort the board {#sort-the-board}

The sort button beside **Board** picks how each column is in order, for you alone:

- **By priority, then newest** - Urgent first, then High, Medium and Low, the newest first within each.
- **By hand** - drag a card up or down a column and it stays where you drop it. The order is the same for everyone who sorts by hand, so a dispatcher can line up the work.

![The board's sort menu](sd-board-sort.webp "Sort each column by priority, or by hand")

Anyone who can change tickets can also drag a column by its heading to put the statuses in another order. Click **List** to go back.

## Do the same to many tickets {#bulk}

Tick tickets and use **Bulk Action** to:

- **Edit** their technician, priority, category and project in one window - each is left as it is unless you pick something for it. A technician gets one email listing them all, and closed tickets keep who closed them. A ticket only goes on its own client's project or an internal one - the others are skipped, and the message says how many. When they're all on one project that has [phases](/service-desk/projects#phases), there's a **Phase** too
- add or remove **Tags**
- **Mark as Read**, to take the bold off them without opening each one
- **Reply or Add a Note** to each of them at once - see below
- **Merge into a Ticket**, when several tickets are about the same problem - the window a ticket's own **Merge into Another Ticket** opens, with **Also move their replies onto it** to bring the conversations across
- **Link Together**, to keep them apart but [related](/service-desk/working-a-ticket#related) - the same outage at several clients
- **Resolve** them
- **Delete** them

### Reply to many tickets at once {#bulk-reply}

**Reply or Add a Note** opens **Update & Reply**, which sends the same reply to every ticket you ticked - handy when an outage affects many clients. Placeholders such as `[First Name]` and `[Ticket]` are filled in for each ticket as it's sent, and you can pick a [canned response](/service-desk/canned-responses). Pick the status the tickets move to, or leave it - each keeps its own, and a New one becomes Open. Set the time worked on each - left empty, no time is booked - or tick **Mark as internal** to add a note only your team sees. Mentions don't tell anyone from here - mention someone in a note on the ticket itself.
