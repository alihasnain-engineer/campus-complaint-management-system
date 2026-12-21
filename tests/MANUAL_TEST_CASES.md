# Student Verification Checklist

Use your XAMPP installation and record your own actual results, dates and screenshots. These are instructions, not a claim that the student has executed them.

| ID | Type | Preconditions / test input and steps | Expected result | Student result |
|---|---|---|---|---|
| TC-01 | Positive | Import database; sign in with student and admin accounts separately. | Correct dashboards; logout returns to login. | Pending |
| TC-02 | Positive | Student submits title "Fan not working", Electricity, Room 12, description. | One row saved with correct student_id and Pending status; shown under My complaints. | Pending |
| TC-03 | Positive | Admin opens TC-02 complaint, selects In Progress, clicks Update; student logs in again. | Database status and student badge match In Progress. | Pending |
| TC-04 | Negative | Student signs in, enters spaces-only title and otherwise valid inputs, submits. | Validation message; no complaint added. | Pending |
| TC-05 | Positive | Admin opens dashboard; compare the four totals and category table to SQL below. | Summary matches actual records, including categories with zero. | Pending |
| TC-06 | Negative | Try to open admin.php as a student; sign in as the second student. | Admin route is forbidden; second student cannot see first student's complaints. | Pending |
| TC-07 | Negative | Submit wrong password on login. | Error; no successful dashboard access. | Pending |
| TC-08 | Persistence | Stop and restart Apache/MySQL, open database again. | Complaints and updated status still stored. | Pending |

## Checking counts in phpMyAdmin

Select campus_complaints > SQL and run:
```sql
SELECT COUNT(*) AS total FROM complaints;
SELECT status, COUNT(*) AS total FROM complaints GROUP BY status;
SELECT category, COUNT(*) AS total FROM complaints GROUP BY category;
```

Missing category/status groups in these queries have zero complaints. Compare each to the administrator dashboard.

Record date, tester, actual result, PASS/FAIL and evidence path for each test. Keep a copy of your own progress record and do not mark unexecuted tests as passed.
