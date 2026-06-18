### Scope

- Reviewed all PHP files in the project.
- Added access control checks to every PHP file under the `admin/` directory.
- Fixed confirmed SQL injection, stored XSS, and related export/chart injection issues found during review.

### Authentication and Authorization

Session-based access control was added to all PHP entry points under `admin/`.
Unauthenticated requests are now redirected to `../index.php` and execution stops immediately.

Affected admin files include:

- `admin/admin.php`
- `admin/dashboard.php`
- `admin/exportdata.php`
- `admin/invoiceprint.php`
- `admin/logout.php`
- `admin/paymantdelete.php`
- `admin/payment.php`
- `admin/room.php`
- `admin/roomconfirm.php`
- `admin/roomdelete.php`
- `admin/roombook.php`
- `admin/roombookdelete.php`
- `admin/roombookedit.php`
- `admin/staff.php`
- `admin/staffdelete.php`

### SQL Injection Fixes

The following SQL injection patterns were fixed with minimal changes:

- Cast `id` parameters from `$_GET` to integers before they are used in SQL conditions.
- Escaped user-controlled form fields before they are concatenated into SQL statements.
- Applied the same protection to the remaining vulnerable confirmation flow in `admin/roomconfirm.php`.

Files covered by these changes include:

- `admin/paymantdelete.php`
- `admin/roombookdelete.php`
- `admin/roomdelete.php`
- `admin/staffdelete.php`
- `admin/invoiceprint.php`
- `admin/roombookedit.php`
- `admin/roombook.php`
- `admin/room.php`
- `admin/staff.php`
- `admin/roomconfirm.php`
- `home.php`

### Stored XSS Fixes

Database-backed values that were previously rendered directly into HTML are now encoded before output.
This prevents stored payloads from executing in admin pages and invoice views.

Affected pages include:

- `admin/room.php`
- `admin/staff.php`
- `admin/roombook.php`
- `admin/payment.php`
- `admin/roombookedit.php`
- `admin/invoiceprint.php`

### JavaScript Injection Hardening

`admin/dashboard.php` previously built chart data by concatenating database values directly into JavaScript source.
This was changed to use `json_encode(...)` so chart data is emitted safely.

### Export Hardening

`admin/exportdata.php` was updated to reduce spreadsheet formula injection risk.
Values starting with `=`, `+`, `-`, or `@` are now prefixed before export so they are treated as plain text by spreadsheet software.

