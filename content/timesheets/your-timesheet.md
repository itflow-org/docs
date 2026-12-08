---
title: Your timesheet
description: Keeping your timesheet - the ticket time it fills in by itself, hours on charge codes, time off, submitting it at the end of the pay period, and what happens after.
where: Timesheets > My Timesheet
---

With [timesheets](/admin/timesheets) switched on, you have a timesheet for each pay period: the hours you worked, what you spent them on, and any time off. Most of it fills itself in from the time on your tickets - the rest you add a day at a time.

Open it from **Timesheets** in the menu, under **Tools**. **My Timesheet** opens on this pay period and this week.

![My Timesheet](ts-timesheet.webp "A timesheet: the period's totals along the top, a row a day, and leave left down the side")

At the top:

- whether it's been submitted, approved or sent back
- your own time zone, if you've set one in [Preferences](/getting-started/account#preferences) - the days on your timesheet follow it
- the pay period, with the arrows for the one before and after. Click the dates to come back to this one.

Along the top are the period's totals: the **Total hours**, worked and on leave, the **Ticket time** and how much of what you worked it was, with its billable share, **Lost time**, **Leave** and - if you're paid by the hour and your admin has set it - **Overtime**.

Under them, a tab for each week of the period with its total, and a row for each day: its hours, and a chip for each thing they went on. A day so far that's short of your normal hours says **Under 8 h**, and a closure day says which one. Down the side is the [leave](/timesheets/leave) you have left, and what you've [paid for yourself](#paid-for-yourself).

## Fill in a day {#a-day}

Click a day to open it on the side. It saves as you type - the foot of the page says **All changes saved**. The arrows at the top go to the day before and after.

![A day on a timesheet](ts-day.webp "A day: its ticket time, hours on charge codes, and what's left of the normal day")

**Ticket time** is the time worked on your ticket replies and notes that day - it fills in by itself, on the day the work was done. Under it is each note, with when it was worked and its ticket; **The tickets** opens them in a window. To change it, change the note on its ticket - see [When the time was worked](/service-desk/working-a-ticket#work-times).

For anything else:

1. Pick a code under **Add time to a charge code** - **Admin**, **Training**, **Travel**, **PTO**, whatever your admin has set up.
2. Type the hours - **7.5** or **7:30**.
3. Add a **Note** with the speech bubble, if you like. A code that needs one - **Lost time**, say - asks for it.

The cross takes a code off the day. A code your admin has set a daily limit on says so if you go over it.

If your admin counts unaccounted time, a day that's over shows the part of your normal day that isn't on ticket time or a code as **Lost time - Unaccounted**. It goes down as you add time.

**I could not take a rest break this day** is there for a day you couldn't - your approver sees it, and it's in the payroll report.

### Time off {#time-off}

Time off goes on its code the same way - **PTO**, **Sick leave**, **Unpaid leave** - and comes out of your [leave balance](/timesheets/leave). To book time off ahead, open the day and add the hours: your admin decides whether days still to come take any code, only leave, or nothing. A bank that can't go below zero won't take more than you have left.

Closure days - public holidays your company is shut - fill themselves in on the **Holiday** code with your normal hours, once they come.

## Submit it {#submit}

At the end of the pay period, check your days and click **Submit for Approval** at the foot of the page. Your approver is told.

- **Take it back**, while it waits, opens it again to change something. Submit it again after.
- If your approver sends it back, it says why at the top. Put it right and submit it again.
- Once it's approved, it says who approved it and when, and it's locked.

Your admin may lock a period some days after it ends - only an approver can change it then - and send reminders: a notification and an email on the period's last day, and when it's late. Turn yours off with **Remind me to fill in my timesheet** in [Preferences](/getting-started/account#preferences).

> [!NOTE]
> Once a day is on a submitted or approved timesheet, the time on its ticket notes can't be changed, and a note with time on it can't be archived - ITFlow says why. A ticket or client with time on a timesheet waiting for approval can't be deleted until it's approved or sent back.

If your company doesn't approve timesheets, there's nothing to submit: your hours count as you go.

## What you paid for yourself {#paid-for-yourself}

With [trips](/billing/trips) or [expenses](/finance/expenses) in use, the side of your timesheet lists the trips in your own vehicle and the expenses you paid personally in the period, and whether each is still **To pay back**, **To reimburse** or **Paid back**. They're paid back in Trips and Expenses as usual - the timesheet just shows them beside your hours.

## Someone else's timesheet {#someone-elses}

If you approve someone's timesheets, or your role can see everyone's, the person picker at the top opens theirs. You see it as they do, and can correct their hours if your role lets you - they're told in ITFlow what you changed. See [Approving timesheets](/timesheets/approving).
