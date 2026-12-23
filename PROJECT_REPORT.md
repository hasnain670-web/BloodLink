# BloodLink
## Blood Donor Directory & Request Portal
### Team 14 — Semester Project

| Student full name | Registration number |
|---|---|
| Safi Ahmad | 24MDBCS717 |
| Muhammad Hasnain | 24MDBCS648 |
| Muhammad Maaz Khan | 24MDBCS665 |

## 1. Abstract
BloodLink is a responsive web application that helps people locate registered blood donors by blood group and geographical area and submit blood requests. The portal separates public directory functionality from private administrator coordination. Donor listings and requests are moderated before publication. A MySQL database stores donor accounts, profiles, availability and requests.

## 2. Problem statement and objectives
People seeking information about potential blood donors need a structured way to search by blood group and location. This project provides a central directory with availability controls and a request workflow.

Objectives:
- Register donors and securely authenticate users.
- Search approved donor records by blood group, city and area.
- Let donors manage availability and edit their profiles.
- Accept blood requests through a validated form.
- Allow administrators to approve, reject and manage fulfillment.
- Restrict private contact information to authorized administrators.

## 3. Justification of technology selection

| Technology | Purpose and justification |
|---|---|
| HTML5 | Semantic, accessible pages, tables and forms |
| CSS3 | Custom responsive layout, branding and visual styling |
| Bootstrap 5 | Consistent buttons, forms, tables and utility classes |
| JavaScript | Mobile navigation and password visibility controls |
| jQuery | Form password confirmation, notes counter, moderation confirmation |
| PHP 8.1+ | Server-side form processing, validation, session management and database access |
| MySQL / MariaDB | Relational storage, indexes, foreign keys and integrity constraints |
| Apache / XAMPP | Convenient local server and database development environment |

## 4. User roles and functional requirements

| Role | Capabilities |
|---|---|
| Visitor | View home, filter approved donors, view approved requests, submit request, register account |
| Donor | Visitor functions plus sign in, update availability, edit own profile, track requests submitted while signed in |
| Administrator | Sign in, filter all submissions, view private contact details, approve/reject donor profiles, approve/reject/fulfill blood requests |

## 5. System architecture

The browser sends HTTP GET or POST requests to PHP pages. HTML and Bootstrap/CSS render the interface; JavaScript and jQuery supply interactive enhancements. PHP validates input and authorization, then uses PDO prepared statements to read and write MySQL records.

```
Browser (HTML + CSS + Bootstrap + JavaScript + jQuery)
                      |
                  HTTP request
                      v
           Apache / PHP application
        (validation, sessions, moderation)
                      |
               PDO prepared statements
                      v
               MySQL database
```

## 6. Database design (ER model)

```
users
  PK id  | email UNIQUE | password_hash | role | created_at
     |
     +---- 1 : 0..1 ---- donors
     |                   PK id, FK/UNIQUE user_id
     |                   full_name, blood_group, city, area, phone
     |                   available, status, is_demo, timestamps
     |
     +---- 1 : 0..N ---- blood_requests
                         PK id, nullable FK user_id
                         requester_name, phone, blood_group, city, hospital
                         units, needed_by, urgency, notes, status, is_demo
                         timestamps
```

A registered donor has one profile. Each user can submit multiple requests. Guest submissions have a null user_id. Each record has a unique numeric identifier. Indexed status and location/group support filtering.

## 7. Workflows

Donor: Register → pending profile → administrator review → approved or rejected → approved donor appears in the directory → donor updates availability or edits profile → edited profile returns to pending.

Request: Submit → pending → administrator review → approved → public request (while not expired) → manual coordination → fulfilled or rejected.

## 8. Security and privacy controls

- Secure PHP password hashing and verification; no stored plaintext password.
- Prepared PDO statements and enumerated filter/action values.
- PHP input validation regardless of browser-side checks.
- Escaped dynamic HTML content.
- Session regeneration after authentication and strict, HTTP-only, SameSite cookies.
- CSRF token verification on state-changing web forms.
- Role-based access controls, donor updates constrained to the authenticated user.
- Packet-level confidentiality requires HTTPS; local XAMPP HTTP is only for fictional data.
- No public phone number, email, requester name or notes.
- Headers limiting framing, script/style origins, referrer information and caching.
- CLI-only admin provisioning; no default admin password.
- Login throttling limited to a session. This is not a production-ready security program.

## 9. Testing approach

Follow TEST_PLAN.md for functional checks, invalid inputs, access controls, privacy, persistence and responsive display. The included sample data is fictional and intentionally cannot authenticate.

## 10. Scope and limitations

BloodLink is an academic information portal. It is not a medical blood-matching engine, verified blood bank, patient record system or emergency service. Donor eligibility and compatibility are not evaluated by the software. Admins coordinate manually; no email/SMS delivery or clinical verification is implemented. Genuine sensitive information must not be entered during demonstration.

## 11. Future enhancements

Verified institutional accounts, appointment scheduling, consent revision and deletion workflow, accessibility review, audit logs, notification opt-in, privacy review, stronger rate limiting and production database permissions.

## 12. Conclusion

The project combines the required front-end technologies with PHP and MySQL to deliver a coherent, responsive blood donor directory, request submission workflow, donor dashboard and administrator moderation system suitable for a semester demonstration.
