---
title: Leave
description: Leave balances on timesheets - leave banks such as PTO and sick leave, how they're earned and used up, the year end, each person's own rate, adjustments and history.
where: Admin > Settings > Timesheets > Leave Banks
access: Admins set up leave banks; everyone sees their own balance
---

A leave bank is a balance of time off: PTO, sick leave, vacation. Hours put on its charge codes on a timesheet come out of it, and it's filled up as people earn leave - each pay period, per hour worked or once a year - or by hand. ITFlow starts with two, **PTO** and **Sick**, earning nothing until you say how.

## Your balance {#balance}

Your [timesheet](/timesheets/your-timesheet) shows each bank you have down its side: what's left today, how it's earned, and - when you've booked time off ahead - what's left after that.

**History** lists what went in and came out, newest first: what was earned each pay period, a yearly grant, the year end, adjustments by hand and the days you used it.

![Leave history](ts-leave.webp "A leave bank's history: what was earned, granted and used, and the balance today")

## Set up a leave bank {#set-up}

Go to **Admin > Settings > Timesheets > Leave Banks**, and click **New Leave Bank** - or **Edit** on a bank's menu.

![The window for a leave bank](adm-leave-bank.webp "A leave bank: the codes that use it up, how it's earned, a limit, and what happens at the year end")

- **Name** - PTO, Sick, Vacation.
- **Uses up hours on** - the [charge codes](/admin/timesheets#charge-codes) whose hours come out of it. A code belongs to one bank.
- **Earned** - **Each pay period**, **Per hour worked**, **Once a year**, or **Not earned** (adjusted by hand only).
- **Hours earned** - how much, each pay period, for each so many hours worked, or each year. For **Per hour worked**, **Per hours worked** is how many - 1 hour for every 30 worked, say. Hours worked are ticket time and hours on work and lost-time codes - not leave or breaks, nor unaccounted time unless it's paid.
- **At most** - nothing more is earned while it's full.
- **At year end** - **Keep it all**, **Keep up to** so many hours, or **Use it or lose it**.
- **The leave year starts** - **On 1 January**, or **On each person's hire anniversary**.
- **Waiting period** - so many days after a person's hire date before they start earning.
- **Can go below zero** - off, hours on its codes are refused once there are none left.

## When leave is earned {#earned}

- **Each pay period** and **Per hour worked** go in as a period is [approved](/timesheets/approving), on its last day - and come off again if it's reopened. When timesheets aren't approved, they go in once the period has settled: when it locks, or a week after it ends.
- **Once a year** goes in at the start of each leave year - not in the year someone was hired, as theirs starts at the next. A bank made part way through a year grants this year's at once.
- At the start of each leave year, what's over the **At year end** limit goes. For the year's first 60 days it's worked out again each night, so a late approval or a correction to last year still counts.

Nothing is earned before a person's hire date, or for pay periods that ended before the bank was made. The nightly work is the **Timesheets** [cron job](/admin/maintenance#cron).

## A person's own leave {#a-persons-own-leave}

On the **People** tab, **Leave** in a person's menu has their balance in each bank, today and after what's booked:

![A person's leave](adm-timesheet-person-leave.webp "A person's leave: their balance, their own rate or left out, and adjustments by hand")

- **Their rate** - their own hours earned, in place of the bank's. Empty is the bank's. **Left out** - they don't have this bank at all. Click **Save Rates**.
- **Add or take off hours** - pick the **Bank**, type the **Hours** (**16**, or **-4** to take some off) and the **Date**, pick **Adjustment** or **Starting balance** - for what they had when you began using timesheets - add a **Note** for their history, and click **Add**.

Under them is each bank's **History**. The cross beside an adjustment or starting balance removes it.
