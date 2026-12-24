
# CIT331 Lab 9 - Campus Events Manager

**Student:** Fatima Hassan  
**Course:** CIT331 Web Technologies  
**University:** Qarshi University

## Task 1: PHP Arrays

Practiced PHP arrays and array functions including count(), array_filter(), array_map() and usort().

## Task 2: JSON File Storage

Created JSON-based event storage using PHP.

Tested loading, saving, adding and restoring events using storage_test.php.

## Task 3: Events List, Filters and Statistics

Created an events listing page with search and category/date filters.

Added statistics for total events, upcoming events, seats and categories.

Used htmlspecialchars() to safely display event information.

## Task 4: Add Event and Validation

Created an event form with server-side validation.

Validation checks:
- Event title length.
- Valid event category.
- Valid event date.
- Required place.
- Seats between 1 and 500.
- Valid organiser email.
- Description length.

Used POST requests to submit the form and redirect after successful saving.

## Task 5: Delete and CSV Export

To be completed.

## Task 6: Poster Upload

To be completed.

## Task 7: JSON API and Live Page

To be completed.

## Security Testing

To be completed.

## Task 6: Poster Upload

| Test | Result |
|---|---|
| Normal PNG | Passed - poster thumbnail displayed |
| File over 1 MB | Not tested |
| fake.jpg (really text) | Not tested |
| shell.png (really PHP) | Not tested |

1. Why is the real type checked with finfo and not with the file name or browser's type?
   Because filenames and browser-provided types can be faked. finfo checks the actual file content.

2. Why does the file get a random name?
   To prevent filename conflicts, overwriting and unsafe filenames.

3. What does .htaccess in uploads protect against?
   It prevents PHP and other executable scripts from running in the uploads folder.

4. Which PHP settings limit upload size?
   upload_max_filesize and post_max_size in php.ini.
   ## Task 7: Attack Table

| # | What I did | What happened | Code that stopped it |
|---|---|---|---|
| 1 | Entered HTML in event title | Not tested | HTML escaping |
| 2 | Entered script in search URL | Not tested | htmlspecialchars |
| 3 | Opened delete.php using GET | Not tested | POST-only check |
| 4 | Used invalid delete ID | Not tested | ID validation |
| 5 | Uploaded a 2MB image | Not tested | File size limit |
| 6 | Uploaded text renamed as PNG | Not tested | finfo and image validation |
| 7 | Opened data and uploads folders | Not tested | .htaccess protection |
| 8 | Used SQL-like text in API ID | API returned Event not found for ID 999; attack input not tested | Integer ID validation |

Something I would still improve:
I would add CSRF tokens to forms, login protection for admin pages, and use a real database.
