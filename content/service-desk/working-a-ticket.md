---
title: Working a ticket
description: The ticket page - replying to the client or your team, logging time, working through tasks, booking a visit, and resolving it when the job's done.
where: Support > Tickets > a ticket
---

Click a ticket to open its page. The line above it - the client, **Tickets**, then the ticket's number - goes back to the client's tickets, or all of them. On the left is the reply box and, under it, the ticket's work in tabs - its conversation, trips and history. On the right is everything you need to work it: its details, its tasks, who it's for, who's copied in and where the work is, what's linked to it - its assets, the documents, files, articles and credentials that help, and other tickets - and the vendor's case.

![A ticket's page: the header, the request, the reply buttons and the conversation on the left, Details, the tasks, the contact and what's linked on the right](sd-ticket.webp "A ticket's page")

Everything you do on a ticket - ticking a task, sending a reply, pinning, resolving, saving a window such as **Edit Ticket** - happens without the page loading again: it stays where you were scrolled to, on the tab you were on, and a message says what was done. A thin line along the top of the screen shows while it's saving.

## The header

At the top: the subject, then when it was opened and where it came from - with **Internal** for [your own work](/service-desk/new-ticket#internal), or **No client** with **Pick a Client** for one from someone who isn't a client yet - and its tags, once it has some: add them from **Tags** in the **⋮** menu. The ticket number and the client are in the path above the ticket, and the contact has their own card on the right. Point at when it was opened for the date and time. Its status, priority and who it's assigned to are the first rows of [Details](#details), on the right.

- Click the subject to change it in place - <kbd>Enter</kbd> or **Save** keeps it, <kbd>Esc</kbd> puts it back. The change goes in the ticket's history.
- When someone else on your team has the ticket open, their picture shows beside when it was opened, with a pen on it while they're writing a reply - point at it for who - so you don't both reply.
- When someone else replies while you have the ticket open - the client, or a note from your team - a bar at the bottom of the screen says who. It says when the ticket is changed somewhere else too - its status set, or someone taking it - in the words its history uses. **Show It** brings it in; what you've typed in the reply box stays where it is.

If you can see invoices and the client owes on invoices past their due date, a red **overdue** badge under the subject says how much - point at it for how many invoices and how late the oldest is, or click it to open them. When you open the ticket from the client, the client's header shows what they owe instead.

Beside the subject on a wide screen, or under it, are **Edit**, which opens **Edit Ticket**, and the one action for where the ticket is:

- **Resolve** while it's open. If the ticket has tasks, they must all be done first.
- **Reopen** and **Close** once it's resolved.
- **Invoice** once a billable ticket is done, or one with [parts](#parts) to bill.

The **⋮** menu has the rest: **[Print Work Order](#work-order)**, **Copy Ticket Number** and **Copy Link** - its link, to send to someone on your team - **[Keyboard Shortcuts](#shortcuts)**, **[Add an Agent](#helpers)** - until someone is helping - **[Add a Part](#parts)**, **Log a Trip**, **Merge into Another Ticket**, **[Link Related Tickets](#related)**, **Move to Another Client**, **Copy as a New Ticket**, **Apply a Template**, **Create Quote**, and **Create Invoice** on a billable ticket or one with parts to bill - while it's open; once it's resolved that's the **Invoice** button - and **Delete Ticket**. With AI set up, it also has **Summarize with AI**, **Triage with AI** and **Write Up as a Document** - see [Using AI](/getting-started/ai). **Write Up for the Knowledge Base** starts a draft article from the ticket - see [Knowledge Base](/service-desk/knowledge-base#write-up).

![The ticket's menu](sd-ticket-menu.webp "The ticket's ⋮ menu")

## Keyboard shortcuts {#shortcuts}

On a ticket, while you aren't typing in a box:

| Key | Does |
|---|---|
| <kbd>R</kbd> | Reply - an email reply, or a public note when it can't be emailed |
| <kbd>N</kbd> | Internal note |
| <kbd>P</kbd> | Public note |
| <kbd>Ctrl</kbd> <kbd>Enter</kbd> | Send the reply, from the reply box - <kbd>&#8984;</kbd> <kbd>Enter</kbd> on a Mac |
| <kbd>E</kbd> | Edit the ticket |
| <kbd>M</kbd> | Assign it to you |
| <kbd>S</kbd> | Change the status |
| <kbd>C</kbd> | Copy someone in - see [CC](#contact-site-and-vendor) |
| <kbd>J</kbd> / <kbd>K</kbd> | The next / previous reply |
| <kbd>A</kbd>, <kbd>H</kbd> | The **All** and **History** tabs |
| <kbd>T</kbd> | The [tasks](#tasks), with **Add a task** ready to type in |
| <kbd>?</kbd> | The list of shortcuts - **Keyboard Shortcuts** in the ticket's **⋮** menu shows it too |

## Print a work order {#work-order}

**Print Work Order** in the **⋮** menu - or your browser's own print - prints the ticket as a work order to take on site or hand to the client, not the page as it looks on screen:

- your company's name and address, the ticket number and when it was opened
- who it's for and how to reach them, the site with its access notes, and the job's status, priority, category, who it's assigned to and when it's booked
- its assets, with their model, serial number and IP address
- the description, and the [fill-ins](#fill-ins) the client can see
- the tasks, as boxes to tick
- the replies the client saw, oldest first
- a sign-off: the date, arrival and departure times, lines for the work done, and signatures for the technician and the client

![A printed work order](sd-work-order.webp "A work order: who and where, the job, its assets, tasks to tick and the conversation, ending with a sign-off")

Internal notes and fill-ins for your team only never print, so a work order is safe to leave with the client.

## Details

The **Details** card, first on the right, shows where the ticket stands. Click a value to change it. On a phone it comes straight after the header.

![The Details card: status, priority, assigned to, SLA, category, scheduled, project and time](sd-ticket-details.webp "Details: click any value to change it")

- **Status** - New, Open, On Hold, and any statuses your admin added, such as "Waiting on Vendor", some of which pause the SLA clock. Click it to pick another - or press <kbd>S</kbd>. Resolved isn't on the list: **Resolve** in the header does that, as it also tells the client.
- **Priority** - Low, Medium, High or Urgent.
- **Assigned to** - the technician working it: click them to pick someone else. They're told when you change it. **Assign to Me** under it takes the ticket in one click - or press <kbd>M</kbd> - and **Add an Agent** in the **⋮** menu brings in [another technician to help](#helpers). Technicians helping show as faces after the name - point at one for their booking. If nobody has it, the first technician to reply where the client can see it - a public note, an email reply or a text reply - is assigned it. An internal note doesn't assign it, so you can look into a ticket or [mention someone](#mention) on it without taking it. Your admin can switch this off.
- **SLA** - the next target and how long is left - point at it for when it's due - or **Breached**, **Met** or **Paused**, with its SLA plan under it. Click it to pick another plan from the list - its deadlines are worked out again from when the ticket was opened. See [SLAs](#slas) below. When the ticket has a due date, it's under the SLA: click it to change it, or **Clear** it, right there. **Set a Due Date** in the **⋮** menu gives it one. Where SLAs aren't used, **Due** is a row of its own.
- **Category** - click it to pick another from the list.
- **Scheduled** - when the visit or call is booked, and whether it's **Onsite** or **Remote**. Click it to book one or change it - see [Book a visit](#book-a-visit-or-a-call).
- **Project** - the project it's part of, with its phase or progress, when it's on one.
- **Time** - the time on its replies and notes, and who logged it, then how it bills: **Billable** or **Not billable** - click it to change it - or the invoice or quote it's on. When its time comes out of [prepaid hours](/billing/prepaid-hours), that's under it, with the contract.

Under Details are its [tasks](#tasks).

## Reply to the client or your team {#reply}

Above the conversation are the reply types - point at one for who sees it - each with its own colour. The reply box takes it on along its top edge, its button is that colour, and the replies in the conversation wear it too. Nothing is picked for you, so who sees a reply is always your choice:

| Type | Who sees it |
|---|---|
| **Internal note** (amber) | Only your team. For notes, findings and handovers. |
| **Public note** (teal) | The client, in the client portal. No email is sent. |
| **Email reply** (blue) | The people in its **To** line, by email - the contact and the ticket's CCs to start with - and it shows in the portal. Only there when mail is set up and the contact has an email address. |
| **Text reply** (green) | The contact, by text to their mobile, and it shows in the portal. Only there when [text messaging](/admin/text-messaging) is set up to send and the contact has a mobile number - or someone who isn't a contact is texting on the ticket. With texting set to [Receive only](/admin/text-messaging#receive-only), a ticket that came in by text says so under the reply types, with the number to call. |

Pick one and the reply box opens, with a line at the end of the buttons' row saying exactly who will see it. An email reply carries the conversation so far, as short excerpts, and a link to the ticket that opens without signing in - see [The ticket link in emails](/portal/tickets#ticket-link).

What you type is kept as a draft as you go, with the type you picked and any status a canned response set. Come back to the ticket - after a call, the next day, on another computer - and the reply box is open on that type with your words in it, and the button says the status, to carry on or **discard it**. A status the ticket has by then - someone else put it On Hold, say - isn't shown while it has it, and the button leaves the status as it is. Files you attached aren't kept with a draft - attach them again. It's open too when you come back to a ticket whose timer is still running, on the type you picked last there in this browser, or **Internal note**. A timer that only started as you opened the ticket leaves it shut. Either way the page isn't moved down to it.

![The reply box with Email reply picked](sd-reply.webp "The reply box: who will see it, the To line, the editor with files, canned responses and the Knowledge Base on its toolbar, the time worked and when, and the button with the statuses on its arrow")

1. Type your reply. To use a canned response, type <kbd>/</kbd> in the reply or click the speech bubble - **Canned Response** - at the start of the reply's toolbar. See [Canned responses](/service-desk/canned-responses). To send a how-to, click the book beside it - **Knowledge Base**, with how many articles might help - see [Knowledge Base](/service-desk/knowledge-base#tickets).
2. Add files with the paperclip - **Attach Files** - on the reply's toolbar if you need to, or drop them onto the reply box. Each one shows under it with its size - its **×** takes it off again.
3. Enter the time worked - the boxes with the stopwatch under the reply - or click ▶ to start a timer and let it count while you work. Type it in hours, minutes and seconds, or all in one box - *1:15* or *1.5* in hours, *90* in minutes - and it's shown back as hours, minutes and seconds. The **+** at the end of it adds 15 minutes, 30 minutes or an hour in one click - the timer stops at the new total. When it was worked fills in from the timer - the work ends now - and shows beside the time with a calendar, as *Today* or, once there's time, *2:05 - 2:30 PM* for today or *Yesterday, 4:00 - 5:15 PM*: click it to type the date, start and end yourself. It's also what decides whether the time bills at an [after-hours rate](/billing/unbilled-time#after-hours). See [When the time was worked](#work-times).
4. Click the button: **Add Note** for an internal note, **Post Note** for a public note, **Send Email** for an email reply, **Send Text** for a text reply - or press <kbd>Ctrl</kbd> <kbd>Enter</kbd> (<kbd>&#8984;</kbd> <kbd>Enter</kbd> on a Mac) in the reply box. Your signature is added to email replies, and they come from you by name at your support address - *Tess Tech | PittPC Support* - see [From addresses](/admin/mail#from-addresses).

The button on its own leaves the status as it is - except that a reply to a New ticket makes it Open. To change the status as the reply goes, click the arrow on the button and pick one: **Add Note** and On Hold while you wait for a part, say, or **Send Email** and Resolved once it's fixed. The list leaves out the status the button gives on its own, and **Resolved** is on it once the tasks are done. A canned response that sets a status shows it on the button, such as *Send Email - Resolved* - or, when it's the status the ticket has, says it stays.

On a billable ticket, a reply with no time asks first: **Send without time**, or **Add time** to go back and enter it.

On a phone, a bar along the bottom of the screen has **Note**, **Email** - **Public note** when it can't be emailed - **Tasks** and **Top**, wherever you've scrolled to.

Sending a reply or note puts the time on it and stops the timer. The ticket comes back with the timer stopped - "Stopped with your reply" - and it stays stopped until you click ▶ to time more. When your admin has the timer start on opening a ticket, it starts again the next time you open the ticket from somewhere else.

What you type is kept as you write. Leave the page, close the browser or get signed out, and it's still in the reply box next time, with a note saying so - pick who it's for to carry on, or **discard it**. Sending it clears it, and one left untouched for a month goes.

Once an email reply is sent, the message at the top says how many people it went to. If nobody got it - the ticket has no contact or CC with an email address, or mail isn't set up - it says so, and the reply is kept as a public note.

### When the time was worked {#work-times}

A note with time on it keeps when the work was done, beside the time in the conversation - "25m (Tue Nov 17, 2:05 - 2:30 PM)".

- Until you type them, the date, start and end follow the timer: the work ends now, and started the time worked ago.
- Click when it was worked - beside the time, with the calendar - and type a start and end - for a visit this morning, or a call you're writing up later - and the time worked follows them. Typing pauses the timer, and *Typed by you* shows under the reply box - click **use the timer** there to go back to it, and to the one line.
- After typing the times, changing the time worked moves the start - the end stays.
- An end before the start runs past midnight - 11:30 PM to 12:45 AM is an hour and a quarter.

A note with time worked won't send without a date, start and end. Times are your company's time zone.

A note holds less than a day's work. With a day or more on the timer - left running overnight, say - the note won't send until you type the time you worked.

### Timers in the top bar {#timers}

A ticket's timer keeps counting when you go to another page. The stopwatch in the top bar shows how many timers have time on them - it pulses while one is running. Click it to see each ticket and its time.

![Ticket timers in the top bar](sd-ticket-timers.webp "Timers: one without a ticket yet, two on tickets, and the time you logged this week")

- Click a ticket to go back to it and log the time.
- **Pause** or **Resume** a timer from here.
- The bin throws a timer's time away, after you confirm - for time that shouldn't go on the ticket.
- At the bottom, the time you've logged on tickets today and this week. The week starts on the day your [calendar does](/getting-started/account#preferences) - the day your company's language starts it.

One timer counts at a time, so the same minutes don't go on two tickets. Starting one - ▶ on a ticket, **Resume** here, or the timer without a ticket - pauses the one that was counting, and a message says which. Opening a ticket while another timer counts doesn't start its timer, even with it set to [start when you open a ticket](/getting-started/account#preferences): the reply box says which timer is counting, and ▶ switches to this ticket.

A timer that has counted for 8 hours without a pause turns red - in the stopwatch, here, and on its ticket - and says when it started, such as *Counting since yesterday 4:52 PM*, in case it was left running.

While a ticket's timer counts, the ticket's browser tab starts with its time - *▶ 0:23*. In the tickets list and on the board, a ticket with a timer shows it beside the ticket number: amber while it counts, grey while it's paused.

Timers are kept in your browser, so the list shows the ones in this browser on this computer.

#### A timer without a ticket {#call-timer}

When the phone rings and you don't know yet whether it needs a ticket, open the stopwatch and click ▶ beside **A timer without a ticket**. It counts like a ticket's timer, and can be paused. Once you know where the time goes:

- **New Ticket** opens [Quick ticket](/service-desk/new-ticket#quick-ticket). The new ticket's timer carries on from yours - picking one of the contact's open tickets there instead adds the time to that one.
- **Add to a ticket** lists your own open tickets - type a number, subject or client to find another. Click one to add the time to its timer and open it.

![Adding the time without a ticket to an open ticket](sd-ticket-timer-find.webp "Add to a ticket: type to find the ticket the time goes on")

### Who an email reply goes to {#email-to}

**Email reply** adds a **To** line above the reply. It starts with the contact, the CCs, and anyone at the client who asked for every update on their company's tickets.

- Click the line to add the technician the ticket is assigned to or another of the client's contacts, or type an email address and press <kbd>Enter</kbd>.
- Click **×** on anyone who shouldn't get this reply.
- A [CC at the vendor](#vendor-cc) is offered but not ticked. Add them, and they get your words in an email of their own. Sent to them alone, the reply stays an internal note.
- Everyone in To gets the email - one email, to the contact, with everyone else copied in (Cc), so they see who else has it and a reply to all reaches everyone. If your admin has switched that off, each gets an email of their own, told why they're getting it.
- What you change is kept for the ticket, so its next email reply starts with the same people. Taking a CC out of To doesn't take them off the ticket - they still get its other emails.
- When the client replies, the people in To who weren't on their reply get it too - see [Replies by email](#replies-by-email).

A reply won't send with nobody in To, or with something in it that isn't an email address - pick **Public note** to post it without an email. A reply sent to several tickets at once with [Reply or add a note](/service-desk/tickets#bulk-reply) still goes to each one's contact and CCs.

### Replies by email {#replies-by-email}

Every email about a ticket - your replies, and the ones ITFlow sends as it moves along - has the same subject: its number in brackets, then its subject, like `[TCK-123] Printer offline`. The client's mail program keeps them together as one conversation. When the client replies, it goes on the ticket - even with a changed subject, as the reply says which of the ticket's emails it answers.

- The people in its To line who weren't on the client's reply get it by email too, with its files, so the CCs hear what the client said as they hear your replies. So does a reply in the client portal or by text. By email, it has to be a reply to one of the ticket's emails - one that only has the number in its subject isn't passed on, as anyone can type a number. Your admin can switch this off.
- Anyone else the client wrote to or copied in on their reply becomes a CC, and the ticket's history says so. Your own team and addresses at your own domain never do.
- A CC's reply is the client's reply too, named by who sent it, and goes on to the contact the same way. A reply from a [CC at the vendor](#vendor-cc) isn't: it's a note from the vendor, which only your team sees.
- What isn't the client talking shows as an internal note, and doesn't reopen the ticket: an out-of-office reply, a bounce saying an email couldn't reach someone, and a reply after the ticket was closed.
- An email from someone who isn't on the ticket - the client's colleague writing from another address, a second engineer - is a note marked as from a stranger, without its attachments: anyone can put a ticket's number in a subject. See [Someone who isn't on the ticket](#stranger).
- Answered the client from your own mailbox? Reply to all with the support address copied in, and it's on the ticket as your reply, emailed to them - nothing more is sent.

How the support mailbox sorts what comes in is in [Mail](/admin/mail#receiving).

### Mention someone on your team {#mention}

In an internal note, type **@** to bring someone on your team in. A list of the agents who can open this ticket comes up, and narrows as you type a name or role. Click one, or press <kbd>Enter</kbd>, and their name goes into the note.

![Typing @jo in an internal note, with Jordan Lee offered](sd-mention-picker.webp "Type @ in an internal note and pick who to mention")

When you add the note, everyone it mentions is told:

- in ITFlow - a notification that opens the ticket at your note
- by email, from the ticket mailbox, with your note and the ticket's details

The message at the top says who was told, and the ticket's history keeps it.

On the ticket, a note that mentions you says **Mentions you**, and your name in it is picked out. **Mentioned me** on the [tickets list](/service-desk/tickets#views) shows the open tickets you've been mentioned on.

![An internal note that mentions you](sd-mention-note.webp "A note that mentions you, as you see it")

- Mentions are for internal notes only. In a public note or an email reply they're plain text and nobody is told - the reply box says so if you switch with a mention in it.
- Only agents who can open the ticket are offered: someone whose role has no access to tickets, or who is kept away from this client, isn't on the list.
- Editing a note tells anyone you add to it, and nobody twice. Take someone out, or archive the note, and it no longer counts as mentioning them.

### The conversation

Under the reply box, the ticket's work is in tabs, each with a count:

- **All** - the whole conversation. **Public** is what the client can see - their replies, and your emails and public notes - and **Internal** the notes only your team can read, with what went to and came from a [CC at the vendor](#vendor-cc).
- **Parts** - the hardware and materials used on it, with **Add a Part**. It shows once a part is added - **Add a Part** in the **⋮** menu adds the first. See [Parts used on a ticket](#parts).
- **Trips** - the driving done for it, with the miles, and **Log a Trip**. It shows once a trip is logged - **Log a Trip** in the **⋮** menu logs the first. See [Trips and mileage](/billing/trips).
- **History** - when it was opened, first answered and resolved, its SLA targets and who worked on it, then every change made to it, newest first: status, priority, who it's assigned to, CCs, tasks done, and what was linked to it or taken off.

Come back to the same ticket - reload it - and the tab you were on is still open. Open it from anywhere else and it starts on **All**.

Above the reply box is the request - what was asked for when the ticket was opened - as the conversation's first message, under who asked: the contact, the agent who opened it, or what raised it, such as a recurring ticket. Its **⋮** has **Quote in Reply** and **Edit**.

#### Pinned replies {#pinned}

**Pin to the Top** in a reply's **⋮** keeps it under the request, above the reply box, for everyone on your team - a handover note, or how the client wants to be reached. **Show** beside it opens the conversation at the reply, and **×** unpins it - so does **Unpin** in its **⋮**. Pinning and unpinning go in the ticket's history.

The conversation is a thread, newest first - or oldest first, see [Long tickets](#long-tickets) - each reply under its writer's picture, with how long ago it was - kept current while the page stays open. Each kind has its colour: a client's reply grey - marked **By text** when they texted it - an internal note amber, a public note teal, an email reply blue and a text reply green, with the time logged with it. An internal note also says **Internal note**, so it's never taken for something the client saw; the others have an icon beside the writer's name - point at it for which kind it is. A text reply says who it was texted to and whether it went. A note that [mentions you](#mention) also says **Mentions you**.

On **All**, what changed - the status, priority, who it's assigned to, CCs, a task done, what was linked, closing it - shows as a small line between the replies, when it changed. More than three in a row show two, with **more changes** for the rest. **Public** and **Internal** leave them out.

#### Long tickets {#long-tickets}

- **New since you last looked** - a line in the conversation above what someone else wrote after you last had the ticket open.
- More than 40 replies show the newest 30, with a button at the end for the rest - **Show 26 Older**, say. A link to an older reply - from a mention, or a pinned reply's **Show** - brings them, opened at it. Printing a work order always has every reply the client saw.
- With more than five replies, **Search the conversation** over it narrows the replies to the ones with every word you type - <kbd>Esc</kbd> clears it.
- **Newest first** beside it turns the conversation round to **Oldest first** - kept for you on every ticket, until you click it again.
- Blank lines a reply ends with are left off.

A long message shows its start, with **Show more** for the rest. The email a client's reply quoted - "On ... wrote:" and what follows - is folded behind **•••** under the reply, as a mail program does: click it to see it.

**Quote in Reply** in a reply's **⋮** puts what it says in the reply box as a quote, under who wrote it - an email reply for the client's, an internal note for one of yours, unless you'd picked a type already.

An email reply also says who it was emailed to - **Emailed to Priya Raghavan and 1 more**. Click that to see each person and where their email stands:

![An email reply, with who it went to](sd-reply-emailed.webp "An email reply: who it was emailed to, and whether each email was sent")

- **Sent** - and when
- **Waiting** or **Retrying** - still in the [mail queue](/admin/mail#the-mail-queue). Until they've gone, the reply says **Sending to**.
- **Failed** - with why, such as an address that doesn't exist. The reply says **Couldn't email** when nobody got it, or how many weren't sent.
- **Bounced** - it went, but came back from their mail server, with why - the mailbox is full, say. The reply says **Email to Priya Raghavan bounced**, or how many bounced, and the ticket gets a note saying so. When it came back from an address the email wasn't sent to - one of them has their mail sent on - the reply says **a bounce came back**, and from where.
- **Cancelled** - someone stopped it in the mail queue

Admins also get a link to the ticket's email in the mail queue, to retry one that failed. The mail queue keeps email for 90 days, so after that the reply still says who it went to, but no longer whether each one went.

Replies from before ITFlow kept this are marked **Public**, as it isn't known whether they were emailed - unless the mail queue still had their email when you updated, in which case they show as email replies too.

Click a picture that's been shrunk to fit to see it full size. Click again, or press <kbd>Esc</kbd>, to close it.

### Pictures in a ticket {#pictures}

Paste or drop a screenshot straight into a reply, a note or the ticket's details. Pictures - yours, those a client puts in from the client portal, and those in a client's email - are kept with the ticket as files rather than inside the text, so a ticket full of screenshots still opens quickly.

- A picture shows where it was put. It isn't listed with the ticket's files.
- An email reply carries its pictures in the email, as you see them.
- A picture from an internal note, put into a reply the client can see, is copied into that reply, so the client sees it too. Merging a ticket copies its pictures into the ticket it goes into.
- Take a picture out when you edit a reply or the ticket's details, or redact it, and it's deleted.
- A picture you copy from a web page - a GIF from Giphy, say - comes in as the site's address, not the picture. ITFlow fetches it as you send, and keeps it with the ticket like a pasted one, so it shows on the ticket and goes inside the email - still moving. One it can't fetch - the site doesn't answer, or it's over 8 MB - stays a link to the site, hidden on the ticket like a client's below and shown in the email only where the mail program loads pictures. A reply sent before 26.12.13 fetches its pictures when you edit and save it.

Pictures a client's email loads from other sites - a logo, or a tracking pixel that tells the sender when the email was read and from where - are hidden, and a note above the conversation says so. Click **Show Pictures** to see them, on the ticket or its quick look. Pictures kept with the ticket always show.

Pictures in tickets from before 26.12.3 move to files by themselves, a batch every minute, with the **Ticket Pictures** job in [Maintenance > Cron](/admin/maintenance#cron).

### A ticket's files {#attachments}

Files attached to a ticket - by you, by the client from the client portal, or with their email - are listed under its details, or under the reply they came with. A picture shows as a small thumbnail.

![A ticket's files](sd-ticket-attachments.webp "A ticket's files: pictures as thumbnails, one In Files already, and the client's email")

Click a picture's thumbnail, its name or **View** to see it full size, over the ticket. The arrows, or the left and right keys, go through the ticket's pictures, those on its replies too. **Open** shows it in a tab of its own and **Download** saves it. Other files open in a new tab with **View**, and a client's email has **Read**.

![A picture attached to a ticket, open full size](sd-ticket-attachment-preview.webp "A picture attached to a ticket, full size: the arrows go through the ticket's pictures, with Save to Files, Open and Download")

#### Save to Files {#save-to-files}

**Save to Files** beside a file, or in the picture's window, puts a copy of it in the client's [Files](/documentation/files-and-documents) - a config a client sent, a vendor's quote, a photo of the rack. The ticket keeps its own.

![The Save to Files window](sd-ticket-attachment-save.webp "Save to Files: the name, the folder, a description, and the ticket's contact and assets to link it to")

1. Change the **Name** if you like. Leave off the extension and it's put back.
2. Pick the **Folder** - it starts in the one you used last for this client.
3. Add a **Description** if you like.
4. Tick the ticket's contact or assets under **Link it to**, to find it on their pages too.
5. Click **Save to Files**.

Once it's there, the file says **In Files** - click that for the copy's quick look, which says which ticket it came from. The copy stays when the file is deleted from the ticket, and a file that moves to another ticket in a merge or split still says **In Files** there. If the copy is archived, **Save to Files** comes back. Saving a file again makes another copy - the window says it's in Files already.

Files take the same kinds of file as an upload, so an email (`.eml`) or a `.log`, say, has no **Save to Files** - and neither does a file on a ticket with no client. Saving takes **Support** at **Modify**, as uploading does. Each one goes in the ticket's **Changes** and the audit log.

### A reply after it's posted {#edit-reply}

A reply that came in by email keeps the email as it arrived, as **Original-parsed-email.eml** under it - and so does a ticket raised by email. **Read** beside it shows who it was from and to, when, its headers, and everything it said, including what ITFlow trimmed off below the reply line. **Download .eml** opens it in your email app.

Each of your team's replies has **Edit or Change Type** and **Archive** in its **⋮**. A client's reply, an email from the vendor, and any reply once the ticket is closed, have **Redact** - to blank out something that shouldn't be kept, such as a password the client sent. Editing an email reply changes it on the ticket and in the portal - the people it was emailed to keep the email as it was sent.

**Edit or Change Type** also changes who sees a note: **Internal note**, **Public note**, or **Email reply**. Email reply makes it public and emails it when you click **Save and Email** - to the people in its **To** line, from whoever wrote it by name, with their signature and the note's files - as the reply box would. It's there while the ticket isn't closed, mail is set up and the contact has an email address, until the note has been emailed. A note the client can see now counts as the ticket's first response, and a ticket nobody had becomes its writer's. The ticket's history says who changed it, and how.

A client's reply also has **Split into a New Ticket** - for when they raise a second problem in a reply. Give it a subject, and pick its priority and who it's assigned to. The new ticket is for the same client and the person who wrote the reply, with what they wrote as its details and their attachments. The reply leaves this ticket, and a note on each ticket points to the other. The client is told about the new ticket as for any other.

**Edit or Change Type** changes a note's time and when it was worked too: change the times and the time worked follows, or change only the time worked and the start moves. Notes from before this, and from bulk replies and the API, ended when they were posted. With [timesheets](/timesheets/your-timesheet) on, a note's time stays as it is once its day is on a submitted or approved timesheet, and a note with time on it can't be archived then - ITFlow says why.

## Contact, site and vendor

These cards have no heading - what's in them says what they are - and their buttons are at the end of the first line.

- **Contact** - who the ticket is for, with their phone numbers, email and PIN. The arrows beside them pick another of the client's contacts from a list, or none. Under them is **CC** - see below - and then the **site**: the location's address, phone, opening hours and access notes, with directions - and the time there, when it's in another time zone than you and the client's primary location. The arrows beside its name pick another of the client's locations.
- **Vendor** - when a vendor is involved, their case number (**Their ticket**), support line, hours and SLA, account number and PIN, email, site and status page - with copy buttons on the case number, account number and address. The arrows beside **Vendor** pick another of the client's vendors; the pencil beside their case number changes it right there - **Add Their Ticket Number** when there's none. It fills itself in from the vendor's first email when it's empty, and their emails with it in the subject find the ticket - see [CCs at the vendor](#vendor-cc).

The client's other open tickets for the same contact or asset, in case they're about the same thing, are under **Also open** on the [Tickets](#related) tab of the Linked card.

**CC** under the contact is who else is copied in on every email about the ticket, such as the client's IT contact. Their replies count as the client's. People the client copies in when they email you are added for you - on the email that raises the ticket, on a reply to one of its emails, or on their email a technician [forwards to support](/admin/tickets#forwarded-email). **Add CC** opens a list - who is copied in, ticked, then the [vendor's people](#vendor-cc), then the client's other contacts with an email: tick several, type any email address, or untick someone to stop copying them in, and it's saved as the list closes. Beside each one, shown when you point at it, the paper plane emails them a link to the ticket, and the **×** stops copying them in. Someone at a vendor you're working the problem with can be a [CC at the vendor](#vendor-cc) instead.

![The Contact card: the contact with their PIN as dots, who's copied in, and the site with its access notes](sd-ticket-contact-pin.webp "The PIN shows as dots until you click the eye")

When someone calls about a ticket, ask for their PIN and click the eye beside **PIN** on the Contact card to check it - it's dots until then, in case your screen is being shared. The PIN is set on the contact.

### CCs at the vendor {#vendor-cc}

Working a problem with a vendor - their support engineer, the ISP's tech? Copy them in as a CC at the vendor, and they're kept apart from the client:

- They get none of the client's emails about the ticket - not when it's opened, booked, resolved or closed - never the link that opens it, and never a client's reply passed on.
- They get an email reply only when you put them in its **To** line, where they're offered but not ticked. Theirs is an email of its own: your words, with the ticket's number and subject - not the link to the ticket or the conversation so far. Sent to them alone, it stays on the ticket as an internal note marked **To the vendor**, which the client never sees. With the client in **To** too, it's your reply to the client as usual, and the vendor gets their own copy - neither sees the other's address.
- What they email back goes on the ticket as an internal note marked **From the vendor**, with its files. It isn't passed on to the client or shown in the portal, and can't be made public - **Quote in Reply** what the client should know, or **Redact** it. The technician the ticket is assigned to is told. It moves a ticket waiting on someone, such as **On Hold**, back to **Open**, but a resolved ticket stays resolved.
- The people they copy in on their emails are CCs at the vendor too, unless they're the client's contacts or at the client's domain.

Someone at the domain of the ticket's [vendor](#contact-site-and-vendor) - its email address or website - or of a CC at the vendor already, is made one when they're copied in: by you, by the client, or on an email. So is anyone at that domain who emails the ticket - their support desk's address, another of their engineers - so theirs is a note from the vendor, with its files, not a stranger's. A no-reply address isn't copied in. They have a **Vendor** badge in the CC list. Point at a CC to move them: the building beside one of the client's makes them a CC at the vendor, and the person beside a CC at the vendor puts them back with the client's. Only the client's CCs have the paper plane.

A vendor's support desk usually answers from its own system, with their ticket number in the subject - "Case 01234567", "SR 1-2345678" - and without yours. An email from the vendor's domain with the ticket's **Their ticket** number in its subject goes on that ticket as a note from the vendor, even when it doesn't answer one of the ticket's emails. **Their ticket** fills itself in from the vendor's first email when it's empty - their automatic "we have your case" too - and the ticket's history says so; one you've set is never changed.

**Add CC** offers the vendor's people, after who's copied in already: the vendor's own email address and the people on [its page](/clients/vendors), then anyone copied in at the vendor on your earlier tickets with the same vendor, or at the vendor's domain - the most recent first. Pick one and they're a CC at the vendor, with their name.

### Waiting on the vendor {#vendor-wait}

Emailing someone at the vendor - a reply with a CC at the vendor in its **To** line, or your own email to them with the ticket's address copied in - leaves the ticket waiting on them, and their answer ends the wait. An out-of-office doesn't, and nor does an email from a no-reply address: that's their system saying it has your email, not someone answering it.

If they haven't answered in the time they take, the technician the ticket is assigned to is told - in the bell and by email - once. That time is the vendor's **SLA** on [its page](/clients/vendors) when it reads like *4 hours*, *Next business day* or *2 business days*, or else 2 business days, counted on your [business hours](/admin/tickets#business-hours) and closure days. With nobody assigned, the admins are told in the bell. Emailing them again - chasing them - starts a new wait.

The vendor card says how long the ticket has waited and when the technician will be told, amber once they're past it - under the CCs when the ticket has no vendor. Point at it for the **×** that stops the wait, when they answered by phone or in their portal. **Start Waiting on Them** on the vendor card starts one for a case you opened that way. Resolving or closing the ticket ends the wait. The tickets list says *Waiting on Dell · 2 days* under the status, and the board has it as a badge on the card.

### Someone who isn't on the ticket {#stranger}

An email from someone who isn't the contact, another of the client's contacts, a CC or one of your team is kept as an internal note marked as from a stranger. The ticket isn't reopened, nothing is passed on, and its attachments aren't added - anyone can put a ticket's number in a subject.

Under the note is who it's from, with two buttons:

- **Add as CC** - they're one of the client's people. They're copied in, and the note becomes their reply, which the client can see.
- **Add as CC at the Vendor** - they're at the vendor. They're copied in as a [CC at the vendor](#vendor-cc), and the note becomes a note from the vendor.

Either way the email's attachments are added to it, with the email itself, as they would have been - ITFlow keeps a stranger's email for 30 days, so after that the note can still be theirs, without its files. Nothing is passed on and the ticket isn't reopened: reply or change the status yourself if it needs it. The ticket's history says who you added.

## Tasks

Tasks are the steps to the job, in the **Tasks** card on the right, under Details. They come from the ticket's template, or you add them - or apply a template to a ticket that's already open, from the **⋮** menu (see [Copy a ticket or apply a template](#copy)).

![The Tasks card: one of three done, two still to do, the line to add one, and the done one under 1 done](sd-ticket-tasks.webp "Tasks: what's still to do, with the done ones folded away")

The card keeps to what's left to do, so it doesn't push the rest of the side down:

- At the top, how many are done, with a bar. Its **⋮** has **Mark All Done** and **Mark All Not Done**.
- The tasks still to do - the first six, then **Show more** for the rest. A long name shows in full when you point at it.
- Click a task's circle when it's done, and it moves down to the done ones - folded under how many there are, such as **3 done**. Click that to see them, and a done task's tick if it isn't done after all.
- Type in **Add a task** and press <kbd>Enter</kbd> - it's ready for the next one straight away. <kbd>T</kbd> takes you there from anywhere on the page.
- Point at a task for its handle, to drag it up or down the list, and its **⋮**: **Edit**, **Require Approval** and **Delete**. **Require Approval** makes the task wait until someone approves it - **Our team** (a technician you pick) or **The client** (a contact, who approves it in the client portal or by email). On a phone or tablet the handle and **⋮** are always there.

The ticket can't be resolved until its tasks are done.

## Linked records

The **Linked** card has what the ticket is about and what helps with it, a tab each - with a count on the ones that have something:

- **Assets** - the devices the ticket is about, and under them the client services it affects, directly or through its asset.
- **People** - the client's people it's about: the new starter being set up, everyone an outage hit, the person whose laptop it is when someone else raised it. Unlike the contact and CCs, they aren't emailed. See [People on a ticket](#people).
- **Documents** - the client's documents that help: the runbook, the how-to, the network diagram.
- **Files** - the client's files: a config backup, a quote, a screenshot.
- **Articles** - [Knowledge Base](/service-desk/knowledge-base) articles it follows, each saying whether the client could read it - in the public help center, in their portal, or not shared with them.
- **Credentials** - the logins the work needs, with the username to copy and the password and 2FA code a click away, as on the client's [Credentials](/documentation/credentials).
- **Tickets** - once there are some: the tickets [related](#related) to it, any client's, and under **Also open** the client's other open tickets for the same contact or asset.

The first tab with something on it opens, or the one you had open when you come back to the same ticket.

Click an asset, person, document, file, article or credential to open its quick look over the ticket, so you don't lose your place or what you're typing - **Open Document**, **Open Article** and the like go to its page.

Each tab has a link under it to link more - **Link People**, **Link Documents**, **Link Files**, **Link Articles**, **Link Credentials**, or **Add Assets** (**Change Assets** once it has some) and **Link Services** on Assets - and so does **Link** at the end of the tabs. Tick what helps in the list that opens, untick what doesn't, and it's saved as the list closes. The **×** beside one, shown when you point at it, takes it off the ticket. Only the client's own records are offered, and each link and unlink goes in the ticket's history. Once a ticket is closed nothing more can be linked, and only the tabs with something on them show.

Merging a ticket links what was linked to it to the ticket it goes into. Moving it to another client takes off the old client's people, documents, files and credentials.

### People on a ticket {#people}

A ticket's contact is who it's for and hears about it, and its CCs are copied in on its emails. **People** are who it's about, with no email: link the new starter to their onboarding ticket, everyone an outage hit, or the person whose machine it is when their manager raised it.

1. Click **Link** at the end of the Linked card's tabs, then **Link People** - or **Link People** under the **People** tab.
2. Tick the people at the client it's about, and untick any it isn't. It's saved as the list closes.

You can also pick them under **People** when you raise the ticket - see [New Ticket](/service-desk/new-ticket). Each person shows with their job title - click one for their quick look - and the **×** beside them, when you point at it, takes them off. Linking and unlinking go in the ticket's history.

The ticket shows on each person's page too, on their **Tickets** tab with the ones they're the contact on, marked **Linked**. **Copy as a New Ticket** starts with the same people.

The vendor and the project can also be set on the **Related** tab of **Edit Ticket** - **Add Vendor** and **Add to a Project** in the card's **+** open it there - and the change shows in the ticket's history.

## Fill-ins

A ticket raised from a template that asks questions has a **Fill-ins** card with the answers. A question left blank shows as **Not answered**: click the pencil to answer it, and the answer goes into the ticket's text wherever it's still waiting.

![A ticket raised from New Hire Onboarding, with its Fill-ins card and the tasks for the answers given](sd-ticket-template.webp "A ticket from a template: the answers in its Fill-ins card, and the tasks for those answers")

## Book a visit or a call

Click **Scheduled** in the Details card, pick the **Date and time**, **How long** it takes - an hour unless you pick otherwise - and whether it's a **Remote** or **Onsite** visit. **Agent** is who does it: picking someone else gives them the ticket, and the agent who had it is emailed that it's off their calendar. Under the fields is that agent's day, so you can see when they're free. If they already have a ticket or an event at that time, ITFlow books it anyway and tells you what overlaps.

![The Schedule window](sd-ticket-schedule.webp "Schedule: the date and time, the agent, how long, remote or onsite - and the agent's day")

If you've set **My time zone** in [your preferences](/getting-started/account#preferences), the time you pick, and the booking on the ticket, are on your own clock - ITFlow keeps it in the company's time for the client and everyone else.

The contact, the CCs and the assigned technician are emailed the start and end, with a calendar invite, and the ticket shows on the [calendar](/service-desk/calendar) for that long. Changing or cancelling it tells them the same way. A contact who agreed to texts is texted the time too, and reminded before it - see [Texts to clients](/admin/text-messaging#texts-to-clients).

## Get help from another technician {#helpers}

A ticket can have more than one technician on it. The one it's **Assigned to** stays the lead; the others help.

1. Click **Add an Agent** in the ticket's **⋮** menu - or, once someone is helping, the **+** after their faces on **Assigned to** in **Details**.
2. Pick the **Agent** - anyone who can open the ticket.
3. Under **When**, pick **Same time as the lead** (it moves, and is cancelled, with the lead's booking), **A time of their own** - with the **Date and time** and **How long**, and their day underneath - or **Not booked**.
4. Click **Add**.

![The Add an agent window](sd-ticket-helper.webp "Add an agent: who, and when - with the lead, a time of their own, or not booked")

They're emailed their booking with a calendar invite of its own, so it never replaces the lead's - or, when they aren't booked, that they're on the ticket. A helper finds the ticket under **Mine** and on their dashboard, has their booking on the [calendar](/service-desk/calendar) and in their calendar link, and is emailed the client's replies as the lead is. The client is only ever told about the lead's booking.

Click a helper's face in the **Details** card to change their booking, or **Take Off** to take them off the ticket - a booking they had is cancelled, and they're emailed the cancellation. If a helper becomes the one it's assigned to, they're the lead from then on.

## Resolve and close

When the work is done, click **Resolve**. ITFlow:

- emails the contact that it's resolved (when client emails are on), with a button to reopen it if it isn't fixed
- closes it by itself after a set time - your admin picks how long - unless the client replies, which reopens it

A resolved ticket is reopened by **Reopen**, or by a reply that sets a working status such as Open. Either way its resolution SLA starts again.

Click **Close** to close it straight away. Closing is final: a closed ticket can't be reopened. Clients are asked how you did when a ticket closes.

### When the client never answers {#no-response}

For a client who hasn't replied after several tries, use the arrow beside **Resolve** and pick **Resolve - No Response**. The window has your admin's message for this - set in [Mail > Previews](/admin/mail#wording) - filled in for the ticket - change it if you like, then click **Send and resolve**.

- The message goes on the ticket as a public note, and to the contact and CCs in place of the usual "resolved" email, when client emails are on.
- The ticket is resolved, and closes on its own as usual - without asking the client how you did.
- If they reply before it closes, it reopens like any resolved ticket.

## Copy a ticket or apply a template {#copy}

- **Copy as a New Ticket** opens **New Ticket** with this ticket's subject, details, priority, category, billing, contact, asset and tasks, for the same client. Change anything first - pick another client for the same job somewhere else.
- **Apply a Template** puts a ticket template on a ticket that's already open. Pick the template: its tasks are listed for you to change, and it asks its [fill-ins](/service-desk/new-ticket#fill-ins). **Apply** adds the tasks after the ticket's own, and its tags and due time where the ticket has none. The ticket's subject, details, category and priority stay as they are.

## Related tickets {#related}

Link tickets that are about the same thing - one outage at several clients, or a problem that keeps coming back - so each shows the others, and one update or resolve can go to them all. Unlike merging, each ticket stays open with its own client and conversation.

1. In the ticket's **⋮** menu, click **Link Related Tickets** - or **Link Tickets** under the **Tickets** tab of the Linked card, or in its **Link**.
2. Tick the tickets it's related to. Any client's open tickets are offered, and those closed in the last 90 days - search by number, subject or client. The ones it's related to already are ticked: untick one to take it out.
3. Click **Done**, or anywhere else.

![The related tickets list with two tickets ticked](sd-ticket-link.webp "Link Related Tickets: tick the others, any client's")

Linking a ticket to one that's already related to others brings it in with them all. To link several at once, tick them on the [tickets list](/service-desk/tickets#bulk) and use **Bulk Action** > **Link Together**.

The **Tickets** tab of the Linked card on each ticket lists the others under **Related**, with their client, status and technician:

![The Tickets tab with three related tickets at other clients](sd-ticket-related.webp "Related: the same outage at three other clients")

- **Link Tickets** links more.
- The **⋮** beside **Related** has **Reply to all** and **Resolve all**, for this ticket and every open one related to it - one update for an outage, sent to each client from their own ticket. See [Reply to many tickets at once](/service-desk/tickets#bulk-reply).
- The **×** beside a ticket takes it out; the others stay related.

The [tickets list](/service-desk/tickets) shows a link and a count on related tickets. Merging a ticket passes its related tickets to the one it's merged into. You only see the related tickets of clients you can open - the tab says how many others there are.

## Merge, move and delete

- **Merge into Another Ticket** - when two tickets are about the same thing. Pick the ticket to keep and give a reason; this ticket is closed and can move its replies across, with their attachments and the files attached to its request, and you're taken to the one you kept. Work booked on it is taken off, and its technician and client are sent the cancellation. It's the same window as **Merge into a Ticket** on the [tickets list](/service-desk/tickets), for several at once.
- **Move to Another Client** - for a ticket raised under the wrong client, or one with no client yet. Every reply already on it becomes an internal note - the old client's own too, still under their name - so the new client never sees the old conversation; the request stays, as the ticket needs it. **Internal**, first in the list, makes it [your own work](/service-desk/new-ticket#internal): no contact or assets, and not billable. It keeps an internal project; a project of the old client's comes off. CCs who aren't on your team or contacts at the new client come off it, and its [To line](#email-to) starts again. The links to the ticket, and to its task approvals, already emailed to the old client stop working - the new client gets a working link with the next email.
- **Delete Ticket** - only for tickets raised by mistake. Normally resolve or close them instead. A ticket whose time is on a timesheet waiting for approval is kept until it's approved or sent back.

## Billing a ticket

Set the billing on the **Time** row of the Details card to **Billable** for work the client pays for. Once it's resolved, the ticket waits in [Unbilled time](/billing/unbilled-time) with everything else to bill - or click **Invoice** on the ticket to bill it on its own. The Invoice window shows the time each technician logged, the hours that bills, and the rate - the client's contract's, or your default - with any time worked after hours in hours of its own at the after-hours rate (see [Time after hours](/billing/unbilled-time#after-hours)). A new invoice's scope is the ticket's number and subject - change it on the invoice if you like. **Create Quote** in the menu starts a quote from a billable ticket, for work that needs agreeing first.

### Parts used on a ticket {#parts}

Record the hardware and materials that went into the work - an access point, a UPS, a box of cable - and they're billed with the ticket's time.

1. Click **⋮ > Add a Part**, or **Add a Part** on the **Parts** tab.
2. Pick the **Product** from your [products](/billing/products), which fills in the **Part** and its price - or leave it on **Not in Products** and type what it is under **Part**.
3. Add a **Description** if you like, such as its serial number or what it replaced. It goes on the invoice under the part.
4. Set **How many**, the **Price each** if you have Sales access, and the asset it **Went into** - the ticket's own come first.
5. Click **Add Part**.

Anyone who can work the ticket adds parts. Prices are for those with **Sales** access: they see each part's price and can change it, and a part that isn't a product waits for them to give it one. Click a part on the **Parts** tab to change it, or **Remove** it, until it's billed.

The ticket's **Invoice** puts its time and its parts on the same invoice, a line each for the parts - untick any to leave for later, and change a price if you need to. When the ticket's time is already billed, or isn't billable, it bills just the parts. A product that [tracks stock](/billing/products#keep-track-of-stock) comes off the shelf when its part is billed; one there isn't enough of on the shelf waits, and you're told.

Parts on a resolved or closed ticket also wait in [Unbilled time](/billing/unbilled-time#parts), and on an invoice's [Add Unbilled Work](/billing/invoices#add-unbilled-work). Merging a ticket moves its parts to the one you keep.

## SLAs

An SLA (service level agreement) sets how fast you reply to and fix tickets, by priority - for example, an Urgent ticket gets a first response within an hour and is fixed within four. A ticket gets the SLA the client's [contract](/billing/contracts#in-force) sets for its priority, or your default.

The ticket's **SLA** row shows the next target: **First response due in 2 hours**, then the resolution target once you've replied where the client can see it. Internal notes don't count as a response - but moving the ticket into a status your admin set to [count as the first response](/admin/tickets#first-response) does, such as "Assigned". A status that pauses the SLA, such as On Hold, stops the clock. When a target is close, the ticket turns amber; once it's missed, it shows **Breached**, and the SLA alert address and the technician are emailed. A late first response stops showing as **Breached** once you've replied - the row moves on to the resolution target - and stays marked as missed on **Respond by** and in the SLA reports. Your admin sets SLAs up in [Tickets, statuses and SLAs](/admin/tickets).

To give one ticket another plan, click the pencil on its **SLA** row - or open **Edit Ticket** and go to **Planning** - and pick the **SLA plan**, or **No SLA**. Its targets are worked out again from when the ticket was opened, and the change goes in the ticket's history. A plan picked this way stays when the ticket is edited, until its priority changes - that gives it the new priority's plan.
