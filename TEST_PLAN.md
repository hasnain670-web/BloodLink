# Manual Test Plan

## Preparation
Import schema.sql, optionally import sample_data.sql, create an admin with the CLI script, start Apache/MySQL, then open the portal. Use fictional data only. Results are to be recorded after running locally; this checklist does not claim these tests have already passed.

| ID | Test | Expected behavior |
|---|---|---|
| F01 | Open homepage after schema import | Live counts; no setup error |
| F02 | Register donor with valid inputs | Account created, dashboard displays pending status |
| F03 | Try duplicate donor email | Registration refused; no duplicate profile |
| F04 | Submit mismatched password confirmation | Browser and server reject |
| F05 | Sign in with correct / incorrect credentials | Correct login redirects by role; incorrect rejected |
| F06 | Admin approves a pending profile | Approved profile visible in directory |
| F07 | Search by blood group, city, area | Matching approved profiles only |
| F08 | Donor changes availability to unavailable | Profile reflects unavailable; omitted from available-only search |
| F09 | Donor edits details | Profile returns to pending and disappears from public directory |
| F10 | Submit request as guest or donor | Request starts pending; confirmation includes ID |
| F11 | Admin approves request with future needed date | Request visible publicly |
| F12 | Admin chooses fulfilled or rejected | Request removed from active public list |
| F13 | Donor views own requests | Only own signed-in submissions shown |
| F14 | Visit About | Team 14 and assigned members/IDs are correct |
| F15 | Reload app or restart Apache | Saved records persist in MySQL |
| S01 | Access admin.php signed out | Redirect to sign-in |
| S02 | Access admin.php as donor | 403 Access denied |
| S03 | Submit a form missing CSRF token in a local test | 403 Invalid request; no changes |
| S04 | Submit invalid blood group or date | Server rejects |
| S05 | Use HTML-like text in donor name / notes (local demo) | Rendered text escaped; no executable markup |
| S06 | Inspect public donor and request HTML | No real private phone/email/requester/notes fields |
| S07 | Inspect database users table | Passwords are hashes; example demo account cannot sign in |
| S08 | Enter invalid credentials five times in one session | Sixth attempt blocked for five-minute window |
| S09 | Sign out and reopen dashboard | Sign-in required |
| U01 | Resize browser to mobile width | Navigation collapses and forms/cards stack; no unusable overflow |
| U02 | Toggle password visibility | Field shows/hides value |
| U03 | Enter request notes | jQuery character counter updates |
| U04 | Disable external network | Custom styles provide fallback; bundled jQuery remains available |

## Notes
A genuine runtime test requires PHP 8.1+ with PDO MySQL, Apache, and MySQL/MariaDB. Do not report tests as passed unless you actually exercise them.
