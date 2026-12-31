# PHP Practical: Future Value Application – Enhancement

## Objective
Enhance the Future Value Calculator from Program 2 so that:
1. The results are displayed below the input form on the same webpage, instead of opening a separate results page.
2. After each successful calculation, all three text boxes are cleared (set to empty strings).

Continue to retain the validation and date features from Program 2.

## Files
- `index.php` – main page and form. Complete the TODO sections in this file.
- `display_results.php` – original Program 2 results page, supplied as a reference. The enhanced application should no longer navigate to this separate page.
- `main.css` – page styling.
- `tests/test_future_value_inline.php` – automated test cases.
- `.github/workflows/php-autograding.yml` – GitHub Actions workflow.

## Student tasks

### Task 1: Display results below the form
1. Change the form so that it submits to `index.php` (the same page).
2. Process the submitted values in `index.php`.
3. Keep the form visible after submission.
4. If the inputs are valid, display the calculated results below the form:
   - Investment Amount
   - Yearly Interest Rate
   - Number of Years
   - Future Value
5. Do not redirect the user to `display_results.php`.

### Task 2: Clear the text boxes after a successful calculation
After a valid calculation, assign empty strings to the three form variables:
- `$investment = '';`
- `$interest_rate = '';`
- `$years = '';`

The input elements should therefore render with empty `value` attributes after a successful calculation.

If validation fails, retain the submitted values so the user can correct them.

### Retain Program 2 validation
Keep the validity checks introduced in Program 2:

| Field | Validation |
|---|---|
| Investment Amount | Required, numeric, greater than 0 |
| Yearly Interest Rate | Required, numeric, greater than 0 and less than or equal to 15 |
| Number of Years | Required, numeric, greater than 0 and less than or equal to 50 |

Use these error messages:

- `Investment is a required field.`
- `Investment must be a valid number.`
- `Investment must be greater than zero.`
- `Interest rate is a required field.`
- `Interest rate must be a valid number.`
- `Rate must be greater than zero and less than or equal to 15.`
- `Years is a required field.`
- `Years must be a valid number.`
- `Years must be greater than zero and less than or equal to 50.`

### Retain the date display
At the bottom of the webpage, display the current date using PHP's `date()` function, in `dd/mm/yyyy` format:

`This calculation was done on 23/12/2026.`

The date must be generated dynamically, not hard-coded.

## Calculation
The future value uses annual compounding:

`Future Value = Investment × (1 + Yearly Interest Rate / 100) ^ Number of Years`

Example: investment = 100, rate = 5, years = 10 gives `$162.89`.

## Test cases

| No. | Test | Input (Investment, Rate, Years) | Expected result |
|---:|---|---|---|
| 1 | Valid calculation | 100, 5, 10 | Future Value `$162.89` below the form |
| 2 | Another valid calculation | 1000, 10, 2 | Future Value `$1,210.00` below the form |
| 3 | Empty investment | empty, 5, 10 | Investment required error |
| 4 | Non-numeric investment | abc, 5, 10 | Investment valid-number error |
| 5 | Zero investment | 0, 5, 10 | Investment greater-than-zero error |
| 6 | Empty interest rate | 100, empty, 10 | Interest rate required error |
| 7 | Rate above 15 | 100, 15.1, 10 | Rate range error |
| 8 | Empty years | 100, 5, empty | Years required error |
| 9 | Years above 50 | 100, 5, 51 | Years range error |
| 10 | Successful calculation clears fields | 100, 5, 10 | All three input values are empty |
| 11 | Validation error retains entries | 100, 16, 10 | Submitted values remain in the form |
| 12 | Same-page submission | 100, 5, 10 | Form action targets `index.php`; results are on that page |
| 13 | Current date | valid calculation | Date appears in `dd/mm/yyyy` format |

## Run locally with XAMPP
1. Start Apache in XAMPP.
2. Copy this project folder into `xampp/htdocs/`.
3. Open `http://localhost/future-value-inline-starter/`.
4. Enter the investment amount, yearly interest rate, and number of years.
5. Click **Calculate**.
6. Confirm that the results appear below the form and that all three text boxes are empty after a successful calculation.
7. Try invalid values and confirm that the error appears while the entered values remain available for correction.

## Run automated tests locally
From the project folder, run:

```bash
php tests/test_future_value_inline.php
```

The starter contains TODO sections, so the functional tests are expected to fail until the required implementation is completed.

## GitHub Actions
1. Create a GitHub repository, for example `PHP_Future_Value_Enhancement`.
2. Upload all files and folders from this ZIP.
3. Keep the workflow file at `.github/workflows/php-autograding.yml`.
4. Push the files to the `main` branch.
5. Open the **Actions** tab to see the automatic test run.
6. After completing the program, push again. GitHub Actions will rerun the tests and report PASS or FAIL.

GitHub Actions runs the PHP application temporarily for testing. GitHub Pages cannot execute PHP, so this workflow does not publish a permanent PHP website. Use PHP-supported hosting if a public live PHP URL is required.
