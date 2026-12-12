---
title: Timesheets and payroll settings
description: Switching timesheets on, and setting them up - the pay period, approving, reminders, the normal week, ticket time, overtime, charge codes, leave banks and each person's details.
where: Admin > Settings > Timesheets
access: Admins
---

Timesheets give everyone on your team a timesheet for each pay period, filled in partly by itself from the time on their tickets, for an approver to check and payroll to be run from. This page is setting them up. For keeping one, see [Your timesheet](/timesheets/your-timesheet).

## Switch timesheets on {#switch-on}

Timesheets are a [module](/admin/settings#modules) of their own, off until you switch them on:

1. Go to **Admin > Settings > Modules**.
2. Switch on **Timesheets**, and click **Save**.

**Timesheets** then shows in everyone's menu, under **Tools**, and **Admin > Settings** has a **Timesheets** page with four tabs: **Timesheets**, **Charge Codes**, **Leave Banks** and **People**. Switched off again, it all goes from the menus and the reminders stop - nothing anyone entered is lost.

Everyone keeps their own timesheet, whatever their role. Seeing other people's, correcting them and approving them take the **Timesheets** level of their [role](/admin/roles):

| Level | Lets them |
|---|---|
| **Read** | See everyone's timesheets, Team and the [payroll report](/timesheets/payroll) |
| **Modify** | Correct other people's hours |
| **Full** | Approve, send back and reopen timesheets |

A person's own approver, set on the [People](#people) tab, can see, correct and approve their timesheets without any of these.

## The Timesheets tab {#settings}

![Admin > Settings > Timesheets](adm-timesheets.webp "The company's rules for timesheets: the pay period, approving, reminders, hours, ticket time and overtime")

**Pay period**

- **Timesheets cover** - **Semi-monthly** (the 1st to the 15th and the 16th to the end of the month), **Monthly**, **Every two weeks** or **Weekly**. A timesheet already kept stays on its own dates, so change this on the first day of a new period.
- **First day of a pay period** - for **Every two weeks**: any first day of a pay period. The others follow from it.
- **Weeks start on** - **Monday** or **Sunday**, for the weeks a timesheet is laid out in and for weekly overtime.

**Approving and locking**

- **Timesheets are submitted and approved** - on, each person submits their timesheet at the end of the period and their approver approves it. Off, the hours just count: there's nothing to submit, and leave is earned once a period has settled.
- **Hours on days still to come** - **Any code**, **Leave only** (to book time off ahead) or **None**.
- **Lock a period after it ends** - so many days after a period ends, only someone who corrects timesheets can change it. **0** never locks.

**Reminders** - a notification and an email, once each, from the **Timesheets** [cron job](/admin/maintenance#cron):

- **Remind on a pay period's last day**
- **Remind when still not submitted** - so many days after the period ends, with approval on. **0** is off.

Anyone can turn their own reminders off in [Preferences](/getting-started/account#preferences).

**Hours**

- **Hours shown as** - **Decimal** (7.5) or **Hours and minutes** (7:30). Reports and exports stay decimal.
- **Normal week** - the hours in a normal day, Monday to Sunday. It's what a day is checked against for **Under** and unaccounted time, and what a closure day is filled in with. Left empty, it's the business days and hours of your [SLAs](/admin/tickets#business-hours), shown faintly. A part-timer can have their own on the [People](#people) tab.

**Ticket time**

- **Fill in ticket time** - the time worked on ticket replies goes on timesheets by itself, on the day the work was done in each person's own [time zone](/getting-started/account#preferences).
- **Billable is** - **All ticket time**, **Tickets marked billable** or **Every ticket for a client**. It's for the billable share on timesheets and the payroll report - not what is invoiced. Time on an internal ticket is never billable.
- **Round each day's ticket time to** - no rounding, or the nearest 6, 15 or 30 minutes.

**Overtime and lost time** - overtime is for people paid by the hour:

- **Overtime over hours a day** and **Overtime over hours a week** - empty is no overtime. Hours past the weekly limit are counted on the day they're worked.
- **Normal hours nothing accounts for are lost time** - once a day is over, the part of a normal day not on ticket time, a code, leave or a break shows as unaccounted lost time.
- **Pay unaccounted time** - off, it's counted but not paid, and earns no leave.

**California rules** - **Time not on a code goes on**: for the people on [California rules](/timesheets/california), the time between their start and end that isn't on ticket time or a code can go on a paid work or lost-time code, up to its daily limit. Left as **Nothing**, it shows as **Not on a code** - still worked and paid.

## Charge codes {#charge-codes}

Charge codes are what people put hours on that aren't ticket time: admin, training, travel, time off. ITFlow starts with **Admin**, **Training**, **Travel**, **Lost time**, **PTO**, **Holiday**, **Sick leave**, **Unpaid leave** and **Lunch** - change them to suit.

![Charge Codes](adm-charge-codes.webp "Charge codes: each with its kind, whether it's paid, who can use it and its limits")

Click **New Charge Code**, or **Edit** on a code's menu:

![The window for a charge code](adm-charge-code.webp "A charge code: what kind of time it is, whether it's paid, who can use it, and its limits")

- **Name** and **Color** - the colour marks its hours on timesheets.
- **Kind** - **Work** and **Lost time** are hours worked; **Leave** is time off; a **Break / lunch** is accounted for but not worked.
- **Paid** - whether it counts toward paid hours.
- **Who can use it** - the roles that see it. None picked is everyone.
- **At most a day** - the most hours a day anyone can put on it.
- **Needs a note** - why time was lost, say.
- **Fill in closure days** - see [below](#closure-days).

**Move Up** and **Move Down** set the order the codes are offered in. A code with hours on approved timesheets keeps its kind and whether it's paid, as those timesheets were paid that way - archive it and make a new one to change them. **Archive** takes a code off timesheets and keeps the hours on it; a code nothing was ever put on can be deleted.

### Closure days {#closure-days}

The [closure days](/admin/tickets#closure-days) in **Admin > Settings > Tickets > SLAs** fill themselves in on timesheets, on the code with **Fill in closure days** on - **Holiday** to start with - with each person's normal hours that day. A closure day fills in once it has come, on timesheets that are still open. Adding or removing a closure day puts open timesheets right at once, and the message after says how many changed. Approved timesheets are left as they were.

## Leave banks {#leave-banks}

A leave bank is a balance of time off - PTO, sick leave - used up by the hours on its charge codes, and earned each pay period, per hour worked or once a year. See [Leave](/timesheets/leave).

## People {#people}

The **People** tab lists everyone on your team with how they're paid, their approver, their normal week and their leave. **Keep one** and **Left out**, beside the search, switch between those who keep a timesheet and those who don't.

![People](adm-timesheet-people.webp "People: who keeps a timesheet, how they're paid, who approves theirs, and their leave")

**Edit** on a person's menu:

![The window for a person](adm-timesheet-person.webp "A person: whether they keep a timesheet, their normal week, approver, pay and California rules")

- **Keeps a timesheet** - off for people who don't, such as the owners: no timesheet, reminders or leave, and they're left off Team.
- **Normal week** - their own hours a day, for a part-timer - 6 a day, say, or 0 on days off. All empty is the company's week.
- **Approves their timesheets** - their approver, who sees and corrects their timesheets too. Empty is anyone with **Full** Timesheets access.
- **Employee ID** - for payroll. It's in the [payroll report](/timesheets/payroll) and its exports.
- **Pay** - **Hourly**, **Salaried** (no overtime) or **Contractor** (no overtime, no California rules).
- **Hire date** - for leave waiting periods and leave years that start on their anniversary.
- **California non-exempt rules, from** - see [California rules](/timesheets/california).

**Leave** on a person's menu sets their own rate for each bank, or leaves them out of one, and adds or takes off hours by hand - see [A person's own leave](/timesheets/leave#a-persons-own-leave).
