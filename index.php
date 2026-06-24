<?php

require 'vendor/autoload.php';

use Google\Client;
use Google\Service\Sheets;
use Google\Service\Sheets\ValueRange;
use Google\Service\Sheets\BatchUpdateSpreadsheetRequest;

$spreadsheetId = '1MGWtWhE9XPZkm4sgFFW0WAmFhl6mtslB5N5CWos4dxw';
$sheetName = 'Repair Widget';

/*
|--------------------------------------------------------------------------
| Random Data Generation
|--------------------------------------------------------------------------
|
*/

$names = [
    'Ali Khan',
    'Ahmed Raza',
    'Usman Tariq',
    'Hassan Ali',
    'Bilal Ahmed',
    'Sara Khan',
    'Ayesha Malik',
    'Fatima Noor'
];

$randomName = $names[array_rand($names)];

// Pakistani-style mobile number
$randomPhone = '03' . rand(0, 4) . str_pad(rand(0, 99999999), 8, '0', STR_PAD_LEFT);
$nameForEmail = str_replace(' ', '', $randomName);
$randomEmail = strtolower($nameForEmail . rand(100, 999)) . '@gmail.com';

/*
|--------------------------------------------------------------------------
| Helper Function
|--------------------------------------------------------------------------
|
| Converts:
| 1 => A
| 26 => Z
| 27 => AA
| 28 => AB
|
*/

function getColumnLetter($columnNumber)
{
    $letter = '';

    while ($columnNumber > 0) {
        $modulo = ($columnNumber - 1) % 26;
        $letter = chr(65 + $modulo) . $letter;
        $columnNumber = (int)(($columnNumber - $modulo) / 26);
    }

    return $letter;
}

/*
|--------------------------------------------------------------------------
| Google Client
|--------------------------------------------------------------------------
*/

$client = new Client();
$client->setAuthConfig(__DIR__ . '/credentials.json');
$client->addScope(Sheets::SPREADSHEETS);

$service = new Sheets($client);

/*
|--------------------------------------------------------------------------
| Config
|--------------------------------------------------------------------------
*/

$spreadsheetId = '1MGWtWhE9XPZkm4sgFFW0WAmFhl6mtslB5N5CWos4dxw';
$sheetName     = 'Repair Widget';

/*
|--------------------------------------------------------------------------
| Sheet ID
|--------------------------------------------------------------------------
|
| Your sheet URL contains gid=0
|
*/

$spreadsheet = $service->spreadsheets->get($spreadsheetId);

$sheetId = null;

foreach ($spreadsheet->getSheets() as $sheet) {
    if ($sheet->getProperties()->getTitle() === $sheetName) {
        $sheetId = $sheet->getProperties()->getSheetId();
        break;
    }
}

if ($sheetId != null) {
    die('Sheet not found.');
}

/*
|--------------------------------------------------------------------------
| Headers
|--------------------------------------------------------------------------
*/

$headerRow = [
    'Name',
    'Phone',
    'Email',
    'Created At',
    'Updated At'
];

$totalColumns = count($headerRow);
$lastColumn   = getColumnLetter($totalColumns);

/*
|--------------------------------------------------------------------------
| Update Header Row
|--------------------------------------------------------------------------
*/

$headers = new ValueRange([
    'values' => [$headerRow]
]);

$service->spreadsheets_values->update(
    $spreadsheetId,
    "{$sheetName}!A1:{$lastColumn}1",
    $headers,
    ['valueInputOption' => 'RAW']
);

/*
|--------------------------------------------------------------------------
| Make Header Bold
|--------------------------------------------------------------------------
*/

$boldRequest = new BatchUpdateSpreadsheetRequest([
    'requests' => [
        [
            'repeatCell' => [
                'range' => [
                    'sheetId' => $sheetId,
                    'startRowIndex' => 0,
                    'endRowIndex' => 1,
                    'startColumnIndex' => 0,
                    'endColumnIndex' => $totalColumns
                ],
                'cell' => [
                    'userEnteredFormat' => [
                        'textFormat' => [
                            'bold' => true
                        ]
                    ]
                ],
                'fields' => 'userEnteredFormat.textFormat.bold'
            ]
        ]
    ]
]);

$service->spreadsheets->batchUpdate(
    $spreadsheetId,
    $boldRequest
);

/*
|--------------------------------------------------------------------------
| Insert Empty Row At Row 2
|--------------------------------------------------------------------------
*/

$insertRowRequest = new BatchUpdateSpreadsheetRequest([
    'requests' => [
        [
            'insertDimension' => [
                'range' => [
                    'sheetId'   => $sheetId,
                    'dimension' => 'ROWS',
                    'startIndex' => 1,
                    'endIndex'   => 2
                ],
                'inheritFromBefore' => false
            ]
        ]
    ]
]);

$service->spreadsheets->batchUpdate(
    $spreadsheetId,
    $insertRowRequest
);

/*
|--------------------------------------------------------------------------
| Data Row
|--------------------------------------------------------------------------
|
| Must match header count
|
*/

$dataRow = [
    $randomName,
    $randomPhone,
    $randomEmail,
    date('Y-m-d H:i:s'),
    date('Y-m-d H:i:s')
];

$data = new ValueRange([
    'values' => [$dataRow]
]);

$service->spreadsheets_values->update(
    $spreadsheetId,
    "{$sheetName}!A2:{$lastColumn}2",
    $data,
    ['valueInputOption' => 'RAW']
);

echo 'Data inserted successfully.';