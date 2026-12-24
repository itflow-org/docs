---
title: Tickets
description: Raising, changing, resolving and closing tickets.
---

## GET read.php - List tickets

Needs: Read on Support

Lists tickets, or gets one.

| Parameter | Type | Notes |
|---|---|---|
| `ticket_id` | id | Just this ticket, with its status's name and colour |
| `client_id` | id | Just this client's tickets |
| `open` | yes or no | `1` for tickets neither resolved nor closed, `0` for the rest |
| `ticket_status` | ids | In this status, by its number: `1` New, `2` Open, `3` On Hold, `4` Resolved, `5` Closed, then your own |
| `ticket_priority` | list | `Low`, `Medium`, `High` or `Urgent` |
| `ticket_assigned_to` | ids | Assigned to this [agent](/api/technicians/read). `0` for those assigned to nobody. |
| `ticket_contact_id` | ids | For this [contact](/api/contacts) |
| `ticket_asset_id` | ids | For this [asset](/api/assets) |
| `ticket_project_id` | ids | In this [project](/api/projects). `0` for those in none. |
| `changed_since` | date and time | Added or changed [since then](/api/requests#changed-since) |
| `order` | choice: newest, oldest | `newest` puts the last one added first. Oldest first if you leave it out. |
| `limit` | number | How many to return. 50 if you leave it out. |
| `offset` | number | How many to skip first, for the next [page](/api/requests#paging). |

The filters go together: each one you add leaves fewer tickets. Those that take an id, and `ticket_priority`, take several with commas between them, and find tickets with any of them - `ticket_status=1,2` is New and Open.

`changed_since` counts a new reply as a change to its ticket.

The list has every ticket - new, open, resolved and closed. `ticket_status` is the status's number: 1 New, 2 Open, 3 On Hold, 4 Resolved and 5 Closed, then any you've added in [Admin > Settings > Tickets > Statuses](/admin/tickets#ticket-statuses).

`ticket_id` is the record's id, and what other endpoints take. `ticket_prefix` and `ticket_number` make the number people see, such as TCK-93. `ticket_ccs` is the ticket's [CCs](/api/ticket_ccs), as they were added - `ticket_cc_vendor` is `1` for a [CC at the vendor](/service-desk/working-a-ticket#vendor-cc). `ticket_people` is the contact ids of the [people it's about](/service-desk/working-a-ticket#people), who aren't emailed - archived ones left out.

`ticket_internal` is `1` for an internal ticket, and `0` for a client's or one from someone who isn't a client yet.

### Example: List

```request
{
  "limit": 2
}
```

```response 200
{
  "success": "True",
  "count": 2,
  "total": 1867,
  "data": [
    {
      "ticket_id": "1",
      "ticket_prefix": "TCK-",
      "ticket_number": "1",
      "ticket_source": "Agent",
      "ticket_category": "77",
      "ticket_subject": "Onboarding - site survey and documentation",
      "ticket_details": "<p>Walk the site, record what is here, photograph the comms cupboard and write the first pass of the runbook.</p>",
      "ticket_priority": "Medium",
      "ticket_status": "5",
      "ticket_sla_id": "1",
      "ticket_sla_from": null,
      "ticket_billable": "0",
      "ticket_schedule": null,
      "ticket_schedule_end": null,
      "ticket_onsite": "1",
      "ticket_vendor_ticket_number": null,
      "ticket_vendor_waiting_at": null,
      "ticket_vendor_chased_at": null,
      "ticket_feedback": null,
      "ticket_url_key": "11ElaofkfKa1xMSS7l6rp1UjMx-RivFF",
      "ticket_created_at": "2024-12-04 09:15:00",
      "ticket_updated_at": null,
      "ticket_due_at": null,
      "ticket_resolved_at": "2024-12-06 09:15:00",
      "ticket_no_response_at": null,
      "ticket_archived_at": null,
      "ticket_first_response_at": "2024-12-04 09:40:00",
      "ticket_response_due_at": "2024-12-04 13:15:00",
      "ticket_resolution_due_at": "2024-12-06 09:15:00",
      "ticket_response_sla_met": "1",
      "ticket_resolution_sla_met": "1",
      "ticket_response_sla_alert_stage": "0",
      "ticket_resolution_sla_alert_stage": "0",
      "ticket_closed_at": "2024-12-07 09:15:00",
      "ticket_created_by": "1",
      "ticket_assigned_to": "1",
      "ticket_closed_by": "1",
      "ticket_vendor_id": "0",
      "ticket_client_id": "1",
      "ticket_internal": "0",
      "ticket_contact_id": "3",
      "ticket_location_id": "1",
      "ticket_asset_id": "0",
      "ticket_quote_id": "0",
      "ticket_invoice_id": "0",
      "ticket_project_id": "1",
      "ticket_project_phase_id": "0",
      "ticket_recurring_ticket_id": "0",
      "ticket_template_id": "0",
      "ticket_order": "0",
      "tags": [],
      "ticket_people": [],
      "ticket_ccs": []
    },
    {
      "ticket_id": "2",
      "ticket_prefix": "TCK-",
      "ticket_number": "2",
      "ticket_source": "Agent",
      "ticket_category": "78",
      "ticket_subject": "Onboarding - deploy monitoring and remote access",
      "ticket_details": "<p>Push the monitoring and remote access agents to every machine and confirm each one is reporting in.</p>",
      "ticket_priority": "High",
      "ticket_status": "5",
      "ticket_sla_id": "3",
      "ticket_sla_from": null,
      "ticket_billable": "0",
      "ticket_schedule": null,
      "ticket_schedule_end": null,
      "ticket_onsite": "1",
      "ticket_vendor_ticket_number": null,
      "ticket_vendor_waiting_at": null,
      "ticket_vendor_chased_at": null,
      "ticket_feedback": null,
      "ticket_url_key": "O70Q3LEYopaBd_gP4Tj4aQQp540pejSO",
      "ticket_created_at": "2024-12-05 09:15:00",
      "ticket_updated_at": null,
      "ticket_due_at": null,
      "ticket_resolved_at": "2024-12-07 09:15:00",
      "ticket_no_response_at": null,
      "ticket_archived_at": null,
      "ticket_first_response_at": "2024-12-05 09:40:00",
      "ticket_response_due_at": "2024-12-05 09:45:00",
      "ticket_resolution_due_at": "2024-12-05 17:15:00",
      "ticket_response_sla_met": "1",
      "ticket_resolution_sla_met": "0",
      "ticket_response_sla_alert_stage": "0",
      "ticket_resolution_sla_alert_stage": "0",
      "ticket_closed_at": "2024-12-08 09:15:00",
      "ticket_created_by": "1",
      "ticket_assigned_to": "1",
      "ticket_closed_by": "1",
      "ticket_vendor_id": "0",
      "ticket_client_id": "1",
      "ticket_internal": "0",
      "ticket_contact_id": "3",
      "ticket_location_id": "1",
      "ticket_asset_id": "0",
      "ticket_quote_id": "0",
      "ticket_invoice_id": "0",
      "ticket_project_id": "1",
      "ticket_project_phase_id": "0",
      "ticket_recurring_ticket_id": "0",
      "ticket_template_id": "0",
      "ticket_order": "0",
      "tags": [],
      "ticket_people": [],
      "ticket_ccs": []
    }
  ]
}
```

### Example: One ticket

```request
{
  "ticket_id": 93
}
```

```response 200
{
  "success": "True",
  "count": 1,
  "data": [
    {
      "ticket_id": "93",
      "ticket_prefix": "TCK-",
      "ticket_number": "93",
      "ticket_source": "Email",
      "ticket_category": "77",
      "ticket_subject": "Site internet dropping intermittently",
      "ticket_details": "<p>Connection drops for a minute or two several times an hour. Affecting card processing and handsets.</p>",
      "ticket_priority": "High",
      "ticket_status": "2",
      "ticket_sla_id": "3",
      "ticket_sla_from": null,
      "ticket_billable": "1",
      "ticket_schedule": "2026-12-15 10:00:00",
      "ticket_schedule_end": null,
      "ticket_onsite": "1",
      "ticket_vendor_ticket_number": "V9DAC92E",
      "ticket_vendor_waiting_at": null,
      "ticket_vendor_chased_at": null,
      "ticket_feedback": null,
      "ticket_url_key": "WPAnZxBNFJZVRC3PpePLs-vtAeo28NEW",
      "ticket_created_at": "2026-12-07 11:25:00",
      "ticket_updated_at": "2026-12-14 16:02:00",
      "ticket_due_at": null,
      "ticket_resolved_at": null,
      "ticket_no_response_at": null,
      "ticket_archived_at": null,
      "ticket_first_response_at": "2026-12-07 12:40:00",
      "ticket_response_due_at": "2026-12-07 11:55:00",
      "ticket_resolution_due_at": "2026-12-13 17:37:04",
      "ticket_response_sla_met": "0",
      "ticket_resolution_sla_met": "0",
      "ticket_response_sla_alert_stage": "0",
      "ticket_resolution_sla_alert_stage": "0",
      "ticket_closed_at": null,
      "ticket_created_by": "1",
      "ticket_assigned_to": "1",
      "ticket_closed_by": "0",
      "ticket_vendor_id": "13",
      "ticket_client_id": "1",
      "ticket_internal": "0",
      "ticket_contact_id": "4",
      "ticket_location_id": "1",
      "ticket_asset_id": "1",
      "ticket_quote_id": "0",
      "ticket_invoice_id": "0",
      "ticket_project_id": "3",
      "ticket_project_phase_id": "0",
      "ticket_recurring_ticket_id": "0",
      "ticket_template_id": "0",
      "ticket_order": "0",
      "ticket_status_id": "2",
      "ticket_status_name": "Open",
      "ticket_status_color": "#007bff",
      "ticket_status_description": "Being worked on.",
      "ticket_status_active": "1",
      "ticket_status_pauses_sla": "0",
      "ticket_status_client_reply": "1",
      "ticket_status_reply_status_id": "0",
      "ticket_status_first_response": "0",
      "ticket_status_order": "2",
      "tags": [],
      "ticket_people": [],
      "ticket_ccs": [
        {
          "ticket_cc_id": 1,
          "ticket_cc_name": null,
          "ticket_cc_email": "mwhitfield@ravenwooddental.example",
          "ticket_cc_vendor": 0
        }
      ]
    }
  ]
}
```

### Example: A client's

```request
{
  "client_id": 1,
  "limit": 2
}
```

```response 200
{
  "success": "True",
  "count": 2,
  "total": 96,
  "data": [
    {
      "ticket_id": "1",
      "ticket_prefix": "TCK-",
      "ticket_number": "1",
      "ticket_source": "Agent",
      "ticket_category": "77",
      "ticket_subject": "Onboarding - site survey and documentation",
      "ticket_details": "<p>Walk the site, record what is here, photograph the comms cupboard and write the first pass of the runbook.</p>",
      "ticket_priority": "Medium",
      "ticket_status": "5",
      "ticket_sla_id": "1",
      "ticket_sla_from": null,
      "ticket_billable": "0",
      "ticket_schedule": null,
      "ticket_schedule_end": null,
      "ticket_onsite": "1",
      "ticket_vendor_ticket_number": null,
      "ticket_vendor_waiting_at": null,
      "ticket_vendor_chased_at": null,
      "ticket_feedback": null,
      "ticket_url_key": "11ElaofkfKa1xMSS7l6rp1UjMx-RivFF",
      "ticket_created_at": "2024-12-04 09:15:00",
      "ticket_updated_at": null,
      "ticket_due_at": null,
      "ticket_resolved_at": "2024-12-06 09:15:00",
      "ticket_no_response_at": null,
      "ticket_archived_at": null,
      "ticket_first_response_at": "2024-12-04 09:40:00",
      "ticket_response_due_at": "2024-12-04 13:15:00",
      "ticket_resolution_due_at": "2024-12-06 09:15:00",
      "ticket_response_sla_met": "1",
      "ticket_resolution_sla_met": "1",
      "ticket_response_sla_alert_stage": "0",
      "ticket_resolution_sla_alert_stage": "0",
      "ticket_closed_at": "2024-12-07 09:15:00",
      "ticket_created_by": "1",
      "ticket_assigned_to": "1",
      "ticket_closed_by": "1",
      "ticket_vendor_id": "0",
      "ticket_client_id": "1",
      "ticket_internal": "0",
      "ticket_contact_id": "3",
      "ticket_location_id": "1",
      "ticket_asset_id": "0",
      "ticket_quote_id": "0",
      "ticket_invoice_id": "0",
      "ticket_project_id": "1",
      "ticket_project_phase_id": "0",
      "ticket_recurring_ticket_id": "0",
      "ticket_template_id": "0",
      "ticket_order": "0",
      "tags": [],
      "ticket_people": [],
      "ticket_ccs": []
    },
    {
      "ticket_id": "2",
      "ticket_prefix": "TCK-",
      "ticket_number": "2",
      "ticket_source": "Agent",
      "ticket_category": "78",
      "ticket_subject": "Onboarding - deploy monitoring and remote access",
      "ticket_details": "<p>Push the monitoring and remote access agents to every machine and confirm each one is reporting in.</p>",
      "ticket_priority": "High",
      "ticket_status": "5",
      "ticket_sla_id": "3",
      "ticket_sla_from": null,
      "ticket_billable": "0",
      "ticket_schedule": null,
      "ticket_schedule_end": null,
      "ticket_onsite": "1",
      "ticket_vendor_ticket_number": null,
      "ticket_vendor_waiting_at": null,
      "ticket_vendor_chased_at": null,
      "ticket_feedback": null,
      "ticket_url_key": "O70Q3LEYopaBd_gP4Tj4aQQp540pejSO",
      "ticket_created_at": "2024-12-05 09:15:00",
      "ticket_updated_at": null,
      "ticket_due_at": null,
      "ticket_resolved_at": "2024-12-07 09:15:00",
      "ticket_no_response_at": null,
      "ticket_archived_at": null,
      "ticket_first_response_at": "2024-12-05 09:40:00",
      "ticket_response_due_at": "2024-12-05 09:45:00",
      "ticket_resolution_due_at": "2024-12-05 17:15:00",
      "ticket_response_sla_met": "1",
      "ticket_resolution_sla_met": "0",
      "ticket_response_sla_alert_stage": "0",
      "ticket_resolution_sla_alert_stage": "0",
      "ticket_closed_at": "2024-12-08 09:15:00",
      "ticket_created_by": "1",
      "ticket_assigned_to": "1",
      "ticket_closed_by": "1",
      "ticket_vendor_id": "0",
      "ticket_client_id": "1",
      "ticket_internal": "0",
      "ticket_contact_id": "3",
      "ticket_location_id": "1",
      "ticket_asset_id": "0",
      "ticket_quote_id": "0",
      "ticket_invoice_id": "0",
      "ticket_project_id": "1",
      "ticket_project_phase_id": "0",
      "ticket_recurring_ticket_id": "0",
      "ticket_template_id": "0",
      "ticket_order": "0",
      "tags": [],
      "ticket_people": [],
      "ticket_ccs": []
    }
  ]
}
```

### Example: Open, newest first

```request
{
  "open": 1,
  "order": "newest",
  "limit": 2
}
```

```response 200
{
  "success": "True",
  "count": 2,
  "total": 60,
  "data": [
    {
      "ticket_id": "1866",
      "ticket_prefix": "TCK-",
      "ticket_number": "1866",
      "ticket_source": "Portal",
      "ticket_category": "78",
      "ticket_subject": "Storage pool low space warning",
      "ticket_details": "<p>Monitoring raised a low space alert on the storage pool - under 8% free.</p>",
      "ticket_priority": "High",
      "ticket_status": "1",
      "ticket_sla_id": "2",
      "ticket_sla_from": null,
      "ticket_billable": "0",
      "ticket_schedule": null,
      "ticket_schedule_end": null,
      "ticket_onsite": "0",
      "ticket_vendor_ticket_number": null,
      "ticket_vendor_waiting_at": null,
      "ticket_vendor_chased_at": null,
      "ticket_feedback": null,
      "ticket_url_key": "dfaFn04SR96KJQWHQtD5xKrzMgkD-qmh",
      "ticket_created_at": "2026-12-13 13:25:00",
      "ticket_updated_at": "2026-12-14 16:09:22",
      "ticket_due_at": null,
      "ticket_resolved_at": null,
      "ticket_no_response_at": null,
      "ticket_archived_at": null,
      "ticket_first_response_at": null,
      "ticket_response_due_at": "2026-12-13 14:25:00",
      "ticket_resolution_due_at": "2026-12-14 05:25:00",
      "ticket_response_sla_met": null,
      "ticket_resolution_sla_met": null,
      "ticket_response_sla_alert_stage": "0",
      "ticket_resolution_sla_alert_stage": "0",
      "ticket_closed_at": null,
      "ticket_created_by": "1",
      "ticket_assigned_to": "0",
      "ticket_closed_by": "0",
      "ticket_vendor_id": "0",
      "ticket_client_id": "20",
      "ticket_internal": "0",
      "ticket_contact_id": "78",
      "ticket_location_id": "28",
      "ticket_asset_id": "794",
      "ticket_quote_id": "0",
      "ticket_invoice_id": "0",
      "ticket_project_id": "0",
      "ticket_project_phase_id": "0",
      "ticket_recurring_ticket_id": "0",
      "ticket_template_id": "0",
      "ticket_order": "0",
      "tags": [],
      "ticket_people": [],
      "ticket_ccs": []
    },
    {
      "ticket_id": "1865",
      "ticket_prefix": "TCK-",
      "ticket_number": "1865",
      "ticket_source": "Agent",
      "ticket_category": "80",
      "ticket_subject": "Shared folder permissions wrong after department move",
      "ticket_details": "<p>Two staff moved departments and can still see their old folders but not the new ones.</p>",
      "ticket_priority": "Medium",
      "ticket_status": "2",
      "ticket_sla_id": "1",
      "ticket_sla_from": null,
      "ticket_billable": "1",
      "ticket_schedule": null,
      "ticket_schedule_end": null,
      "ticket_onsite": "0",
      "ticket_vendor_ticket_number": null,
      "ticket_vendor_waiting_at": null,
      "ticket_vendor_chased_at": null,
      "ticket_feedback": null,
      "ticket_url_key": "mH9ucL8NvRrrw7cjLa-Zd_95CO8mpgZp",
      "ticket_created_at": "2026-12-11 12:25:00",
      "ticket_updated_at": "2026-12-14 10:37:34",
      "ticket_due_at": null,
      "ticket_resolved_at": null,
      "ticket_no_response_at": null,
      "ticket_archived_at": null,
      "ticket_first_response_at": "2026-12-11 13:40:00",
      "ticket_response_due_at": "2026-12-11 16:25:00",
      "ticket_resolution_due_at": "2026-12-13 12:25:00",
      "ticket_response_sla_met": "1",
      "ticket_resolution_sla_met": null,
      "ticket_response_sla_alert_stage": "0",
      "ticket_resolution_sla_alert_stage": "0",
      "ticket_closed_at": null,
      "ticket_created_by": "1",
      "ticket_assigned_to": "1",
      "ticket_closed_by": "0",
      "ticket_vendor_id": "0",
      "ticket_client_id": "20",
      "ticket_internal": "0",
      "ticket_contact_id": "77",
      "ticket_location_id": "28",
      "ticket_asset_id": "0",
      "ticket_quote_id": "0",
      "ticket_invoice_id": "0",
      "ticket_project_id": "0",
      "ticket_project_phase_id": "0",
      "ticket_recurring_ticket_id": "0",
      "ticket_template_id": "0",
      "ticket_order": "0",
      "tags": [],
      "ticket_people": [],
      "ticket_ccs": []
    }
  ]
}
```

### Example: An agent's open tickets

```request
{
  "open": 1,
  "ticket_assigned_to": 1,
  "limit": 2
}
```

```response 200
{
  "success": "True",
  "count": 2,
  "total": 40,
  "data": [
    {
      "ticket_id": "93",
      "ticket_prefix": "TCK-",
      "ticket_number": "93",
      "ticket_source": "Email",
      "ticket_category": "77",
      "ticket_subject": "Site internet dropping intermittently",
      "ticket_details": "<p>Connection drops for a minute or two several times an hour. Affecting card processing and handsets.</p>",
      "ticket_priority": "High",
      "ticket_status": "2",
      "ticket_sla_id": "3",
      "ticket_sla_from": null,
      "ticket_billable": "1",
      "ticket_schedule": "2026-12-15 10:00:00",
      "ticket_schedule_end": null,
      "ticket_onsite": "1",
      "ticket_vendor_ticket_number": "V9DAC92E",
      "ticket_vendor_waiting_at": null,
      "ticket_vendor_chased_at": null,
      "ticket_feedback": null,
      "ticket_url_key": "WPAnZxBNFJZVRC3PpePLs-vtAeo28NEW",
      "ticket_created_at": "2026-12-07 11:25:00",
      "ticket_updated_at": "2026-12-14 16:02:00",
      "ticket_due_at": null,
      "ticket_resolved_at": null,
      "ticket_no_response_at": null,
      "ticket_archived_at": null,
      "ticket_first_response_at": "2026-12-07 12:40:00",
      "ticket_response_due_at": "2026-12-07 11:55:00",
      "ticket_resolution_due_at": "2026-12-13 17:37:04",
      "ticket_response_sla_met": "0",
      "ticket_resolution_sla_met": "0",
      "ticket_response_sla_alert_stage": "0",
      "ticket_resolution_sla_alert_stage": "0",
      "ticket_closed_at": null,
      "ticket_created_by": "1",
      "ticket_assigned_to": "1",
      "ticket_closed_by": "0",
      "ticket_vendor_id": "13",
      "ticket_client_id": "1",
      "ticket_internal": "0",
      "ticket_contact_id": "4",
      "ticket_location_id": "1",
      "ticket_asset_id": "1",
      "ticket_quote_id": "0",
      "ticket_invoice_id": "0",
      "ticket_project_id": "3",
      "ticket_project_phase_id": "0",
      "ticket_recurring_ticket_id": "0",
      "ticket_template_id": "0",
      "ticket_order": "0",
      "tags": [],
      "ticket_people": [],
      "ticket_ccs": [
        {
          "ticket_cc_id": 1,
          "ticket_cc_name": null,
          "ticket_cc_email": "mwhitfield@ravenwooddental.example",
          "ticket_cc_vendor": 0
        }
      ]
    },
    {
      "ticket_id": "94",
      "ticket_prefix": "TCK-",
      "ticket_number": "94",
      "ticket_source": "Agent",
      "ticket_category": "82",
      "ticket_subject": "New starter setup - workstation, mailbox and access",
      "ticket_details": "<p>New hire starting a week Monday. Needs the standard build, a mailbox and access to the shared folders.</p>",
      "ticket_priority": "Medium",
      "ticket_status": "3",
      "ticket_sla_id": "1",
      "ticket_sla_from": null,
      "ticket_billable": "1",
      "ticket_schedule": null,
      "ticket_schedule_end": null,
      "ticket_onsite": "0",
      "ticket_vendor_ticket_number": null,
      "ticket_vendor_waiting_at": null,
      "ticket_vendor_chased_at": null,
      "ticket_feedback": null,
      "ticket_url_key": "rX9PYCifbpWwk0dbWUS7uvf039MQyLNR",
      "ticket_created_at": "2026-12-11 12:25:00",
      "ticket_updated_at": null,
      "ticket_due_at": null,
      "ticket_resolved_at": null,
      "ticket_no_response_at": null,
      "ticket_archived_at": null,
      "ticket_first_response_at": "2026-12-11 13:40:00",
      "ticket_response_due_at": "2026-12-11 16:25:00",
      "ticket_resolution_due_at": "2026-12-13 12:25:00",
      "ticket_response_sla_met": "1",
      "ticket_resolution_sla_met": null,
      "ticket_response_sla_alert_stage": "0",
      "ticket_resolution_sla_alert_stage": "0",
      "ticket_closed_at": null,
      "ticket_created_by": "1",
      "ticket_assigned_to": "1",
      "ticket_closed_by": "0",
      "ticket_vendor_id": "0",
      "ticket_client_id": "1",
      "ticket_internal": "0",
      "ticket_contact_id": "1",
      "ticket_location_id": "1",
      "ticket_asset_id": "14",
      "ticket_quote_id": "0",
      "ticket_invoice_id": "0",
      "ticket_project_id": "3",
      "ticket_project_phase_id": "0",
      "ticket_recurring_ticket_id": "0",
      "ticket_template_id": "0",
      "ticket_order": "0",
      "tags": [],
      "ticket_people": [],
      "ticket_ccs": []
    }
  ]
}
```

### Example: Changed since

```request
{
  "changed_since": "2026-12-14T00:00:00Z",
  "limit": 2
}
```

```response 200
{
  "success": "True",
  "count": 2,
  "total": 8,
  "data": [
    {
      "ticket_id": "93",
      "ticket_prefix": "TCK-",
      "ticket_number": "93",
      "ticket_source": "Email",
      "ticket_category": "77",
      "ticket_subject": "Site internet dropping intermittently",
      "ticket_details": "<p>Connection drops for a minute or two several times an hour. Affecting card processing and handsets.</p>",
      "ticket_priority": "High",
      "ticket_status": "2",
      "ticket_sla_id": "3",
      "ticket_sla_from": null,
      "ticket_billable": "1",
      "ticket_schedule": "2026-12-15 10:00:00",
      "ticket_schedule_end": null,
      "ticket_onsite": "1",
      "ticket_vendor_ticket_number": "V9DAC92E",
      "ticket_vendor_waiting_at": null,
      "ticket_vendor_chased_at": null,
      "ticket_feedback": null,
      "ticket_url_key": "WPAnZxBNFJZVRC3PpePLs-vtAeo28NEW",
      "ticket_created_at": "2026-12-07 11:25:00",
      "ticket_updated_at": "2026-12-14 16:02:00",
      "ticket_due_at": null,
      "ticket_resolved_at": null,
      "ticket_no_response_at": null,
      "ticket_archived_at": null,
      "ticket_first_response_at": "2026-12-07 12:40:00",
      "ticket_response_due_at": "2026-12-07 11:55:00",
      "ticket_resolution_due_at": "2026-12-13 17:37:04",
      "ticket_response_sla_met": "0",
      "ticket_resolution_sla_met": "0",
      "ticket_response_sla_alert_stage": "0",
      "ticket_resolution_sla_alert_stage": "0",
      "ticket_closed_at": null,
      "ticket_created_by": "1",
      "ticket_assigned_to": "1",
      "ticket_closed_by": "0",
      "ticket_vendor_id": "13",
      "ticket_client_id": "1",
      "ticket_internal": "0",
      "ticket_contact_id": "4",
      "ticket_location_id": "1",
      "ticket_asset_id": "1",
      "ticket_quote_id": "0",
      "ticket_invoice_id": "0",
      "ticket_project_id": "3",
      "ticket_project_phase_id": "0",
      "ticket_recurring_ticket_id": "0",
      "ticket_template_id": "0",
      "ticket_order": "0",
      "tags": [],
      "ticket_people": [],
      "ticket_ccs": [
        {
          "ticket_cc_id": 1,
          "ticket_cc_name": null,
          "ticket_cc_email": "mwhitfield@ravenwooddental.example",
          "ticket_cc_vendor": 0
        }
      ]
    },
    {
      "ticket_id": "374",
      "ticket_prefix": "TCK-",
      "ticket_number": "374",
      "ticket_source": "Portal",
      "ticket_category": "92",
      "ticket_subject": "Laptop screen cracked - needs replacement",
      "ticket_details": "<p>Laptop was dropped in transit. Screen is cracked and the display is unusable.</p>",
      "ticket_priority": "Medium",
      "ticket_status": "1",
      "ticket_sla_id": "1",
      "ticket_sla_from": null,
      "ticket_billable": "1",
      "ticket_schedule": null,
      "ticket_schedule_end": null,
      "ticket_onsite": "0",
      "ticket_vendor_ticket_number": null,
      "ticket_vendor_waiting_at": null,
      "ticket_vendor_chased_at": null,
      "ticket_feedback": null,
      "ticket_url_key": "GSsC7WgPevfz32aC13nuWk5VTZ2RTF_r",
      "ticket_created_at": "2026-12-13 13:25:00",
      "ticket_updated_at": "2026-12-14 03:15:12",
      "ticket_due_at": null,
      "ticket_resolved_at": null,
      "ticket_no_response_at": null,
      "ticket_archived_at": null,
      "ticket_first_response_at": null,
      "ticket_response_due_at": "2026-12-13 17:25:00",
      "ticket_resolution_due_at": "2026-12-15 13:25:00",
      "ticket_response_sla_met": null,
      "ticket_resolution_sla_met": null,
      "ticket_response_sla_alert_stage": "0",
      "ticket_resolution_sla_alert_stage": "0",
      "ticket_closed_at": null,
      "ticket_created_by": "1",
      "ticket_assigned_to": "0",
      "ticket_closed_by": "0",
      "ticket_vendor_id": "0",
      "ticket_client_id": "3",
      "ticket_internal": "0",
      "ticket_contact_id": "12",
      "ticket_location_id": "5",
      "ticket_asset_id": "142",
      "ticket_quote_id": "0",
      "ticket_invoice_id": "0",
      "ticket_project_id": "0",
      "ticket_project_phase_id": "0",
      "ticket_recurring_ticket_id": "0",
      "ticket_template_id": "0",
      "ticket_order": "0",
      "tags": [],
      "ticket_people": [],
      "ticket_ccs": []
    }
  ]
}
```

## POST create.php - Create a ticket

Needs: Modify on Support

Raises a ticket.

| Field | Type | Notes |
|---|---|---|
| `ticket_subject` | text, required | What it is about, in a line |
| `client_id` | id | The client. Leave it out, or send `0`, for an [internal ticket](/service-desk/new-ticket#internal) - your own work, with no contact or assets, and never billable. |
| `ticket_details` | long text | The description. HTML is kept. A picture in it as data (`<img src="data:image/png;base64,...">`) is kept as the ticket's file, and comes back pointing at `/agent/ticket_attachment.php?attachment_id=...`. |
| `ticket_priority` | choice: Low, Medium, High, Urgent | `Low`, `Medium`, `High` or `Urgent`. Anything else is `Medium`. |
| `ticket_contact_id` | id | Who it's for - one of the client's contacts. Leave it out for no one at the client, as for an alert from a monitoring tool. |
| `ticket_primary_contact` | yes or no | `1` for the client's primary contact when you leave `ticket_contact_id` out |
| `ticket_ccs` | list | Its [CCs](/api/ticket_ccs) - people copied in on every email about it, whose replies count as the client's. Email addresses, as a list or one string separated by commas. One that isn't an email address is refused with `400`, and your own support addresses are left off. |
| `ticket_people` | ids | The [people it's about](/service-desk/working-a-ticket#people) - the new starter, everyone an outage hit - who aren't emailed, unlike the contact and CCs. Contact ids, as a list or one string separated by commas. One that isn't the client's, or is archived, is left off. |
| `ticket_asset_id` | id | One of the client's assets |
| `ticket_vendor_id` | id | A vendor it's with - the client's or yours |
| `ticket_vendor_ticket_number` | text | The vendor's reference for it |
| `ticket_assigned_to` | id | An active agent's `technician_id`. An assigned ticket starts Open, and an unassigned one starts New. |
| `ticket_billable` | yes or no | `1` if the time on it is billable |
| `ticket_template_id` | id | Raise it from this [ticket template](/admin/ticket-templates). See [From a template](/api/tickets/create#template). |
| `ticket_fill_ins` | JSON | The template's fill-ins answered, as an object: `{"Employee Name": "Sam Reyes", "Needs a Computer": "Yes"}` |
| `ticket_status` | number | An open status to start in, by number - `3` On Hold, say. Not Resolved or Closed. Otherwise it starts New, or Open when assigned. |
| `ticket_invoice_id` | id | One of the client's invoices it waits on. When that's paid in full, the ticket gets a note, goes from On Hold back to Open, and its agent is told. |
| `ticket_project_id` | id | The [project](/api/projects) it's part of - one of the client's, or an internal one |
| `ticket_project_phase_id` | id | The project's [phase](/service-desk/projects#phases) it's in - one of that project's, or `0` for none. Moved to another project, a ticket leaves its phase. |
| `ticket_notify` | choice: 1, agents | `1` to tell people about it as when it's raised in ITFlow, or `agents` to tell only your team. See below. |

A contact, asset or vendor that isn't the client's is left off. A project that isn't the client's or an internal one is refused with `400`. The ticket gets its number and SLA as any other ticket does, and its source is **API**.

No email goes out unless you send `ticket_notify`. With `1`, the contact and the ticket's CCs get the **Ticket Created** email (when **Email clients about their tickets** is on, in [Admin > Settings > Tickets](/admin/tickets#emails-about-a-ticket)), the [new-ticket address](/admin/tickets) hears about it, and so does the agent it's assigned to. With `agents`, only the new-ticket address and the agent do - for a ticket the client already has an email about, such as its invoice.

`ticket_reference` is the number people see. `ticket_url` is the link its contact opens it with - the one in its emails - so a form on your website can link to it. When you send `ticket_ccs`, the answer's `ticket_ccs` is the ones added.

### From a template {#template}

With `ticket_template_id`, the ticket gets what the template sets up: its subject and details unless you send your own, its category, priority, billing and agent unless you send them, and its tags, due time and tasks. The tasks that are only for some answers come along when the answers in `ticket_fill_ins` call for them, and the answers fill in the template's square-bracket words in the subject, details and tasks. They stay on the ticket, where [canned responses](/admin/canned-responses) fill them in too.

The answer has `ticket_tasks` too, the number of tasks it got. A template that isn't there or is archived, a required fill-in left out, a choice that isn't one of a list's, or `ticket_fill_ins` that isn't an object is refused with `400` and why in `message`:

A status or invoice that won't do is refused the same way.

The template's id is the number in its address in Admin > Templates > Tickets. Fill-ins are matched by name, whatever the case; ones the template doesn't have are left out. A **Yes or no** fill-in takes `Yes` or `No`, and a **Date** one `2026-11-05`.

### Example: A ticket

```request
{
  "ticket_subject": "Backup job failed on RDG-SRV-01",
  "client_id": 1,
  "ticket_details": "Veeam reported the 01:00 job failed: repository unreachable.",
  "ticket_priority": "High",
  "ticket_asset_id": 8
}
```

```response 200
{
  "ticket_reference": "TCK-1868",
  "ticket_url": "https://itflow.example.com/guest/guest_view_ticket.php?ticket_id=1868&url_key=rNHkwB3tdF4Nv0KH_jfEpRbRGGykQPud",
  "success": "True",
  "count": "1",
  "data": [
    {
      "insert_id": 1868
    }
  ]
}
```

### Example: From a template

```request
{
  "ticket_subject": "New starter: Sam Reyes",
  "client_id": 1,
  "ticket_template_id": 1,
  "ticket_fill_ins": {
    "Employee Name": "Sam Reyes",
    "Needs a Computer": "Yes"
  },
  "ticket_notify": "agents"
}
```

```response 200
{
  "ticket_reference": "TCK-1868",
  "ticket_url": "https://itflow.example.com/guest/guest_view_ticket.php?ticket_id=1868&url_key=t-Ro0rDalF7mZvKBFaDOYYAYPGC2pGwo",
  "ticket_tasks": 3,
  "success": "True",
  "count": "1",
  "data": [
    {
      "insert_id": 1868
    }
  ]
}
```

## POST update.php - Update a ticket

Needs: Modify on Support

Changes a ticket. Only what you send changes, and a closed ticket can't be changed.

| Field | Type | Notes |
|---|---|---|
| `ticket_id` | id, required | The ticket |
| `client_id` | id, required | The ticket's client, or `0` for an internal ticket |
| `ticket_subject` | text | What it is about, in a line |
| `ticket_details` | long text | The description. HTML is kept. A picture in it as data (`<img src="data:image/png;base64,...">`) is kept as the ticket's file, and comes back pointing at `/agent/ticket_attachment.php?attachment_id=...`. |
| `ticket_priority` | choice: Low, Medium, High, Urgent | `Low`, `Medium`, `High` or `Urgent`. Anything else is `Medium`. |
| `ticket_contact_id` | id | Who it's for - one of the client's contacts. Leave it out for no one at the client, as for an alert from a monitoring tool. |
| `ticket_people` | ids | The [people it's about](/service-desk/working-a-ticket#people) - the new starter, everyone an outage hit - who aren't emailed, unlike the contact and CCs. Contact ids, as a list or one string separated by commas. One that isn't the client's, or is archived, is left off. |
| `ticket_asset_id` | id | One of the client's assets |
| `ticket_vendor_id` | id | A vendor it's with - the client's or yours |
| `ticket_vendor_ticket_number` | text | The vendor's reference for it |
| `ticket_assigned_to` | id | An active agent's `technician_id`. An assigned ticket starts Open, and an unassigned one starts New. |
| `ticket_billable` | yes or no | `1` if the time on it is billable |
| `ticket_project_id` | id | The [project](/api/projects) it's part of - one of the client's, or an internal one |
| `ticket_project_phase_id` | id | The project's [phase](/service-desk/projects#phases) it's in - one of that project's, or `0` for none. Moved to another project, a ticket leaves its phase. |

A new `ticket_priority` picks the ticket's SLA again, as on the ticket page. `ticket_project_id` `0` takes it off its project. `ticket_people` is the whole list, so `[]` takes everyone off. Its CCs are added and taken off with [ticket CCs](/api/ticket_ccs).

To change a ticket's status, add a [reply](/api/ticket_replies/create) with `ticket_status`, or resolve or close it.

### Example: Example

```request
{
  "ticket_id": 93,
  "client_id": 1,
  "ticket_priority": "Urgent",
  "ticket_assigned_to": 1
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```

## POST resolve.php - Resolve a ticket

Needs: Modify on Support

Sets a ticket to Resolved, and records whether its resolution SLA was met. A ticket that hadn't had a first response gets one now.

| Field | Type | Notes |
|---|---|---|
| `ticket_id` | id, required | The ticket |
| `client_id` | id, required | The ticket's client, or `0` for an internal ticket |

To say why, add a [reply](/api/ticket_replies/create) with `"ticket_status": 4` instead.

### Example: Example

```request
{
  "ticket_id": 93,
  "client_id": 1
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```

## POST close.php - Close a ticket

Needs: Modify on Support

Resolves a ticket if it isn't already, then closes it, as the key's agent. A closed ticket can't be changed any more.

| Field | Type | Notes |
|---|---|---|
| `ticket_id` | id, required | The ticket |
| `client_id` | id, required | The ticket's client, or `0` for an internal ticket |

### Example: Example

```request
{
  "ticket_id": 93,
  "client_id": 1
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```

## POST reopen.php - Reopen a ticket

Needs: Modify on Support

Puts a resolved ticket back to Open, and its resolution SLA runs again. A closed ticket can't be reopened - raise a new one.

| Field | Type | Notes |
|---|---|---|
| `ticket_id` | id, required | The ticket |
| `client_id` | id, required | The ticket's client, or `0` for an internal ticket |

### Example: Example

```request
{
  "ticket_id": 93,
  "client_id": 1
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```

## POST delete.php - Delete a ticket

Needs: Full on Support

Deletes a ticket that isn't closed. Its replies, tasks, attachments and history go with it, and its trips stay, without it.

| Field | Type | Notes |
|---|---|---|
| `ticket_id` | id, required | The ticket |
| `client_id` | id, required | The ticket's client, or `0` for an internal ticket |

A closed ticket is kept, not deleted - and so is one whose time is on a [timesheet](/timesheets/approving) waiting for approval, with `400` and why in `message`.

### Example: Example

```request
{
  "ticket_id": 93,
  "client_id": 1
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```
