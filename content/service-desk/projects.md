---
title: Projects
description: Group the tickets for a bigger job - a server replacement, an office move, onboarding a new client - and track them against a due date and a budget of hours.
where: Support > Projects
---

A project groups the tickets for a job that's bigger than one ticket. It has a manager, a start and due date, a budget of hours and a scope, and it shows how far along the work is.

A client's project holds that client's tickets. For work across several clients - a rollout to all of them, say - make it an internal project, with no client: it takes any client's tickets, each keeping its own client, contact and billing. A ticket's **Project** picker lists its client's open projects, then the internal ones. [Your own company's client record](/clients/clients#your-company) lists the internal ones with its own.

## The projects list

![The projects list with progress, time against budget and due dates](sd-projects.webp "Projects: progress on tickets and tasks, time logged against the budget, and when each is due")

The tabs are the views you'll want: **Active**, **Mine** (the ones you manage), **Overdue**, **Due soon** (in the next 14 days), **Stalled** (none of its tickets has moved for 14 days), **Over budget** (more hours logged than budgeted), **Ready to close** (every ticket is done), **Completed** and **All**. **Archived**, the box button by the filters, switches to the archived projects - see [Lists](/getting-started/lists).

Each row shows the project's progress on its tickets and tasks, the time logged against its budget (and how much of it isn't billed yet), when it's due, its manager and the latest activity. Change the manager right in the row.

**Bulk Action** has **Edit**, for the manager and due date of the open ones in one window, and marks projects complete, reopens, archives, restores or deletes them. **Export** in the New Project menu downloads the list as a CSV or PDF.

## Start a project

1. Go to **Support > Projects** (or a client's **Projects**) and click **New Project**.
2. Pick the **Client** and give it a **Name**.
3. Pick a **Template** to raise its tickets for you, in order - see below.
4. Pick the **Manager**, and the **Client contact** who signs it off at the client.
5. Set the **Start** and **Due** dates and the **Budget** in hours.
6. Write the **Scope**: what the project is for and what's included.
7. Click **Create**.

![The New Project window](sd-project-new.webp "New Project: client, template, manager, dates, budget and scope")

### Project templates

A project template is a set of ticket templates in order - say, "Client Onboarding": a site survey, documentation, monitoring, backups and a handover. Picking one raises all its tickets, set up as their templates say. A template with [phases](#phases) brings them too, each ticket in its own, their dates laid out from the project's **Start**. Tick **Assign the template's tickets to the manager** to give them all to the project manager. Your admin makes project templates in [Ticket and project templates](/admin/ticket-templates).

## The project's page

![A project's page with its stat cards, tickets tab, scope and details](sd-project.webp "A project's page: warnings, progress, its tickets, scope and team")

Along the top, under its name, is the [phase](#phases) it's at, when it has phases. A warning shows when something needs a look - past its due date, over budget, stalled. Then four cards: **Tickets done**, **Tasks done**, **Time logged** against the budget (with what's billable and not yet invoiced), and **Due**.

- **New Ticket** raises a ticket in the project.
- **Add Tickets** adds **Tickets Already Raised** - ticked in a list of the client's open tickets and those closed in the last 90 days (any client's for an internal project), with the project's own ticked already (untick one to take it off) - or more tickets **From a Project Template**.
- **Edit**, **Mark Complete**, and **⋮** for its tickets on the ticket list, **Archive** and **Delete**.

Then its **Phases**, when it has them - see below. The tabs list its **Tickets** (under each phase, open ones first, with each one's client on an internal project - a page at a time, sorted by the column headers and searched like the other lists), its **Tasks** across every ticket, its **Timeline**, its **Activity** - the replies on its tickets - and **History**. Down the side are the **Scope**, the **Details** (client, contact, manager, dates and budget) and the **Team**, with the hours each person has logged.

### Phases {#phases}

A big project runs in stages - survey and design, build, cutover, handover. Each phase has its own dates and budget of hours, its tickets, and is marked complete and billed on its own. The work can happen in any order; a phase just groups it.

![A project's Phases card](sd-project-phases.webp "Phases: each with its dates, its tickets done, its time against its budget, and what's left to bill")

Click **+ Phase** on the **Phases** card and give it a **Name**, and its **Start**, **Due** and **Budget** in hours if it has them. It goes after the others, starting the day after the last one is due. Each phase shows:

- its number - a tick once it's complete - and where it stands: **Not started**, **Due in 3 days**, **2 days overdue**, **Done**
- its dates, and the time logged on its tickets against its budget. Time counts against the project's budget too.
- its tickets done, and how much of their billable time isn't on an invoice yet - **to bill**
- **Every ticket is resolved or closed**, with **Mark Complete**, once its tickets are done, and how far over its budget it is when it is

Its **⋮** menu has **New Ticket** and **Add Tickets Already Raised** - ticked in the same list as the project's, its own ticked already - **Edit**, **Move Earlier** and **Move Later**, **Mark Complete** or **Reopen**, **Bill** and **Delete**. Deleting a phase leaves its tickets on the project, in no phase.

A ticket's phase is its **Phase**, on the **Related** tab of [New Ticket](/service-desk/new-ticket) and **Edit Ticket** - it shows once the project picked has phases. To move several at once, tick them on the **Tickets** tab and use **Bulk Action > Edit**. A ticket moved to another project leaves its phase behind. The ticket's page shows its phase under its project, and the projects list the phase each project is at.

#### Bill a phase {#bill-phase}

**Bill** in a phase's menu puts its billable tickets that are resolved or closed and not on an invoice yet onto an invoice, at the hours their time comes to - its open ones wait for later. Pick **One line for the phase**, named after it with its tickets listed, or **A line for each ticket**; a new draft or one of the client's drafts; and the date, category and tax. An internal project's phase can have several clients' tickets - each client gets an invoice of their own. Billing needs **Sales** at **Modify**, with invoicing switched on. [Unbilled Time](/billing/unbilled-time) has the rest of the time waiting for an invoice.

### Timeline {#timeline}

The **Timeline** tab shows its phases and booked tickets in time - each phase with dates as a band from its start to its due date, with its booked tickets under it, each as a bar from its booking's start to its end. It runs from the project's start to its due date - or further, when a booking is outside them - by the day, the week or the month, depending on how long that is. A red line marks now, and dashed lines the start and due dates.

![A project's Timeline tab](sd-project-timeline.webp "Timeline: each phase's dates with its bookings under it, and the open tickets not booked yet")

- Blue is open, amber is a booking that has passed while the ticket is still open, and grey is resolved or closed.
- Two bookings of the same technician at the same time are outlined in red, with **Same time as** and the other ticket.
- Click a bar to open its ticket. Point at it for when it's booked.
- **Open and not booked** lists its open tickets with no booking yet. **Book** sets one up.

On the Tickets tab, tick tickets and use **Bulk Action** to **Edit** their technician, priority, category and phase, reply to them, resolve them, or **Take Off the Project**.

## Keep project tickets apart {#apart}

A big project can fill the service desk with tickets that aren't urgent and aren't due on an SLA - its own dates are what count. Switch on **Keep project tickets apart** under **Projects** in **Admin > Settings > Tickets** - it starts off, on a new ITFlow too. While it's on, a ticket that's part of a project:

- is left off the usual views of the [tickets list](/service-desk/tickets#views) - **Open**, **Unassigned**, **Needs reply** and the rest - and has a **Projects** view of its own. It's still under **Mine**, **Mentioned me**, **Closed** and **All**, and the **Project** filter shows a project's tickets as always.
- is left out of the dashboard's unassigned count, the count beside **Tickets** in the menu, and the [Dispatch](/service-desk/dispatch) queue. It still counts in Dispatch's **Workload**.
- has no SLA, and **SLA plan** on Edit Ticket's Planning tab is off for it. Take a ticket out of its project and it gets its SLA back, counted from that moment, so it isn't overdue straight away.
- is booked on the calendar and Dispatch in purple, with the project named under it - on the calendar, a dot in the technician's own colour sits beside their name.

![The Project tickets settings](adm-project-tickets.webp "Project tickets: keep them apart from the service desk")

Switching it off puts everything back as it was, and every open project ticket gets its SLA back, counted from then. A ticket that's already resolved or closed keeps the SLA result it had.

## Finish a project

When the work is done, click **Mark Complete**. A project with tickets still open says how many first. A completed project can be reopened from the same place.
