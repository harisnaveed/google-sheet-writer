# Google Sheet Writer

Suggested GitHub repository name: `google-sheet-writer-php`

## Description

Google Sheet Writer is a small PHP project that connects to Google Sheets with a Google Cloud service account and writes data into a spreadsheet. The current `index.php` script uses the Google API PHP Client to:

- authenticate with a local `credentials.json` service-account file
- connect to a configured Google Spreadsheet
- find the worksheet named `Repair Widget`
- write a header row
- format the header row as bold
- insert a new row at row 2
- add a randomly generated contact record with name, phone, email, created date, and updated date

This project is useful as a starter example for server-side Google Sheets writes from PHP without user OAuth login.

## Tech Stack

- PHP
- Composer
- Google API PHP Client
- Google Sheets API
- Google Cloud service account credentials
- XAMPP or any local PHP web server

## API Used

This project uses the Google Sheets API through the Composer package `google/apiclient`.

The script uses these Google Sheets API features:

- `spreadsheets.get` to read spreadsheet metadata and find the target sheet ID
- `spreadsheets.values.update` to write headers and row data
- `spreadsheets.batchUpdate` to apply formatting and insert rows

## Project Files

- `index.php` - main script that writes data to Google Sheets
- `test.php` - simple Composer autoload test
- `composer.json` - Composer dependency definition
- `composer.lock` - locked dependency versions
- `credentials.json` - Google service-account credentials file required at runtime
- `Google_Sheets_Service_Account_Guide.pdf` - local setup guide for creating Google credentials
- `vendor/` - installed Composer packages

## Requirements

- PHP 8 or newer recommended
- Composer
- A Google Cloud project
- Google Sheets API enabled in that Google Cloud project
- A Google service account JSON key file
- A Google Sheet shared with the service-account email as Editor

## Installation

Clone the repository:

```bash
git clone https://github.com/harisnaveed/google-sheet-writer.git
cd google-sheet-writer
```

Install dependencies:

```bash
composer install
```

If you are using XAMPP, place or clone the project inside your web root, for example:

```text
C:\xampp\htdocs\google-sheet-writer
```

Then open it in your browser:

```text
http://localhost/google-sheet-writer/index.php
```

## Google Credentials Setup

The included PDF guide explains the service-account setup. The required steps are:

1. Open Google Cloud Console:

   ```text
   https://console.cloud.google.com/products
   ```

2. Create a new project or select an existing Google Cloud project.

3. Open the API Library:

   ```text
   https://console.cloud.google.com/apis/library
   ```

4. Search for `Google Sheets API` and enable it.

5. Open the API dashboard:

   ```text
   https://console.cloud.google.com/apis/dashboard
   ```

6. Select `Credentials` from the left sidebar.

7. Click `Create Credentials` and choose `Service Account`.

8. Enter a service-account name, for example:

   ```text
   sheet-writer
   ```

9. Click `Create and Continue`.

10. Skip permissions and principals if they are not required, then click `Done`.

11. Open the newly created service account.

12. Go to the `Keys` tab.

13. Click `Add Key`, then choose `Create New Key`.

14. Select `JSON` and click `Create`.

15. A JSON credentials file will download automatically.

16. Rename that downloaded file to:

```text
credentials.json
```

17. Place `credentials.json` in the project root, next to `index.php`.

18. Copy the service-account email from the service-account details page. It will look similar to:

```text
sheet-writer@your-project.iam.gserviceaccount.com
```

19. Open the target Google Sheet.

20. Click `Share`.

21. Paste the service-account email.

22. Give it `Editor` access.

The integration needs these three items:

- JSON credentials file
- Service-account email address
- Google Sheet URL or spreadsheet ID

## Configuration

In `index.php`, update these values for your own Google Sheet:

```php
$spreadsheetId = 'your-google-spreadsheet-id';
$sheetName = 'Repair Widget';
```

The spreadsheet ID comes from the Google Sheet URL:

```text
https://docs.google.com/spreadsheets/d/SPREADSHEET_ID/edit
```

For example, if the URL is:

```text
https://docs.google.com/spreadsheets/d/1abcDEFghiJKLmnop123/edit
```

then the spreadsheet ID is:

```text
1abcDEFghiJKLmnop123
```

The sheet name must match the worksheet tab name exactly.

## How It Works

When `index.php` runs, it loads Composer dependencies from `vendor/autoload.php`, authenticates using `credentials.json`, and creates a `Google\Service\Sheets` client.

The script then prepares random sample data, including a Pakistani-style mobile number and Gmail address. It writes fixed headers to row 1, applies bold formatting to the header cells, inserts a blank row at row 2, and writes the generated data into that row.

On success, the browser displays:

```text
Data inserted successfully.
```

## Security Notes

Do not publish your real `credentials.json` file publicly. It contains private service-account keys. If this file is ever committed to a public repository, delete the exposed key from Google Cloud Console and generate a new JSON key.

Also make sure your Google Sheet is shared only with the intended service-account email and collaborators.

For a public production repository, it is also common to ignore `vendor/` and `credentials.json`, but those were not added because this project requested only the entries above.
