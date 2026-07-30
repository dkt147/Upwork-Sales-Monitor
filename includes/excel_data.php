<?php
/**
 * excel_data.php
 * ---------------------------------------------------------------
 * Reads bidder + profile data directly from:
 *   assets/data/profile-bidder data.xlsx
 *
 * No external library (PhpSpreadsheet etc.) is required — an XLSX
 * file is just a ZIP archive of XML files, so we read it with
 * PHP's built-in ZipArchive + SimpleXML extensions.
 *
 * Public entry point:
 *   getDashboardExcelData() -> ['bidders' => [...], 'profiles' => [...]]
 *
 * The returned arrays are shaped EXACTLY like the objects bidder.php
 * and profile.php already store in localStorage, so they can be
 * dropped straight in as the "default" dataset.
 * ---------------------------------------------------------------
 */

if (!function_exists('getDashboardExcelData')) {

    /**
     * Main entry point used by bidder.php / profile.php
     */
    function getDashboardExcelData()
    {
        $filePath = __DIR__ . '/../assets/data/profile-bidder data.xlsx';

        if (!file_exists($filePath) || !class_exists('ZipArchive')) {
            return ['bidders' => [], 'profiles' => []];
        }

        $bidderRows  = excelReadSheet($filePath, 'Bidders');
        $profileRows = excelReadSheet($filePath, 'Profiles');

        return [
            'bidders'  => excelMapBidders($bidderRows),
            'profiles' => excelMapProfiles($profileRows),
        ];
    }

    /**
     * Map raw "Bidders" sheet rows -> bidder objects used by bidder.php
     * Sheet columns: Bidder ID | Name | Email | Salary | Pay Day | Skill | Notes
     */
    function excelMapBidders($rows)
    {
        $today = date('M j, Y');
        $bidders = [];

        foreach ($rows as $row) {
            $id = trim((string)($row['Bidder ID'] ?? ''));
            if ($id === '') continue; // skip empty rows

            $bidders[] = [
                'id'        => $id,
                'name'      => trim((string)($row['Name'] ?? '')),
                'contact'   => trim((string)($row['Email'] ?? '')),
                'salary'    => (float)($row['Salary'] ?? 0),
                'payDay'    => (int)($row['Pay Day'] ?? 0),
                'skill'     => trim((string)($row['Skill'] ?? '')),
                'notes'     => trim((string)($row['Notes'] ?? '')),
                'createdAt' => $today,
                'updatedAt' => $today,
            ];
        }

        return $bidders;
    }

    /**
     * Map raw "Profiles" sheet rows -> profile objects used by profile.php
     * Sheet columns: Profile ID | Profile Name | Niche | Bidder ID | Start Date |
     *                Deal Amount | Payment Date | Due Date | Status | URL | Notes
     */
    function excelMapProfiles($rows)
    {
        $today = date('M j, Y');
        $profiles = [];

        foreach ($rows as $row) {
            $id = trim((string)($row['Profile ID'] ?? ''));
            if ($id === '') continue; // skip empty rows

            $profiles[] = [
                'id'          => $id,
                'name'        => trim((string)($row['Profile Name'] ?? '')),
                'niche'       => trim((string)($row['Niche'] ?? '')),
                'bidderId'    => trim((string)($row['Bidder ID'] ?? '')),
                'startDate'   => excelToDateString($row['Start Date'] ?? ''),
                'dealAmount'  => (float)($row['Deal Amount'] ?? 0),
                'paymentDate' => excelToDateString($row['Payment Date'] ?? ''),
                'dueDate'     => excelToDateString($row['Due Date'] ?? ''),
                'status'      => strtolower(trim((string)($row['Status'] ?? 'new'))),
                'url'         => trim((string)($row['URL'] ?? '')),
                'notes'       => trim((string)($row['Notes'] ?? '')),
                'createdAt'   => $today,
                'updatedAt'   => $today,
                'proposals'   => [],
            ];
        }

        return $profiles;
    }

    /**
     * Convert an Excel date (either a numeric serial value or a plain
     * date string) into a "Y-m-d" string, ready for <input type="date">.
     */
    function excelToDateString($value)
    {
        $value = trim((string)$value);
        if ($value === '') return '';

        if (is_numeric($value)) {
            // Excel's date epoch is 1899-12-30
            $unixTimestamp = ((float)$value - 25569) * 86400;
            return gmdate('Y-m-d', (int)$unixTimestamp);
        }

        $timestamp = strtotime($value);
        return $timestamp !== false ? date('Y-m-d', $timestamp) : $value;
    }

    /**
     * Read one worksheet (by name) out of an .xlsx file and return it
     * as a list of associative arrays keyed by the header row values.
     *
     * Example return:
     *   [ ['Bidder ID' => 'B001', 'Name' => 'Ali Khan', ...], ... ]
     */
    function excelReadSheet($filePath, $sheetName)
    {
        $zip = new ZipArchive();
        if ($zip->open($filePath) !== true) {
            return [];
        }

        $sharedStrings = excelLoadSharedStrings($zip);
        $sheetFile     = excelFindSheetFile($zip, $sheetName);

        if (!$sheetFile) {
            $zip->close();
            return [];
        }

        $sheetXmlRaw = $zip->getFromName($sheetFile);
        $zip->close();

        if ($sheetXmlRaw === false) {
            return [];
        }

        $sheetXml = simplexml_load_string($sheetXmlRaw);
        if ($sheetXml === false || !isset($sheetXml->sheetData->row)) {
            return [];
        }

        $rawRows = [];
        foreach ($sheetXml->sheetData->row as $row) {
            $cells = [];
            foreach ($row->c as $c) {
                $ref = (string)$c['r'];
                if (!preg_match('/^([A-Z]+)\d+$/', $ref, $m)) continue;
                $col  = $m[1];
                $type = (string)$c['t'];
                $raw  = isset($c->v) ? (string)$c->v : '';

                if ($type === 's') {
                    // shared string index
                    $raw = $sharedStrings[(int)$raw] ?? '';
                } elseif ($type === 'inlineStr') {
                    $raw = isset($c->is->t) ? (string)$c->is->t : '';
                }

                $cells[$col] = $raw;
            }
            $rawRows[] = $cells;
        }

        if (empty($rawRows)) {
            return [];
        }

        // First row = headers (column letter -> header name)
        $headerRow = array_shift($rawRows);
        uksort($headerRow, 'excelCompareColumns');

        $result = [];
        foreach ($rawRows as $row) {
            $assoc = [];
            $isEmpty = true;
            foreach ($headerRow as $col => $headerName) {
                $headerName = trim($headerName);
                if ($headerName === '') continue;
                $val = $row[$col] ?? '';
                if (trim((string)$val) !== '') $isEmpty = false;
                $assoc[$headerName] = $val;
            }
            if (!$isEmpty) $result[] = $assoc;
        }

        return $result;
    }

    /**
     * Sort spreadsheet column letters (A, B, ... Z, AA, AB, ...) correctly.
     */
    function excelCompareColumns($a, $b)
    {
        $toNum = function ($col) {
            $num = 0;
            foreach (str_split($col) as $char) {
                $num = $num * 26 + (ord($char) - ord('A') + 1);
            }
            return $num;
        };
        return $toNum($a) <=> $toNum($b);
    }

    /**
     * Load xl/sharedStrings.xml into a plain numeric-indexed array.
     */
    function excelLoadSharedStrings(ZipArchive $zip)
    {
        $xmlRaw = $zip->getFromName('xl/sharedStrings.xml');
        if ($xmlRaw === false) return [];

        $xml = simplexml_load_string($xmlRaw);
        if ($xml === false) return [];

        $strings = [];
        foreach ($xml->si as $si) {
            if (isset($si->t)) {
                $strings[] = (string)$si->t;
            } else {
                // Rich text split across multiple <r><t> runs
                $text = '';
                foreach ($si->r as $r) {
                    $text .= (string)$r->t;
                }
                $strings[] = $text;
            }
        }
        return $strings;
    }

    /**
     * Resolve a worksheet's XML file path (e.g. xl/worksheets/sheet2.xml)
     * by matching the visible sheet name from xl/workbook.xml.
     */
    function excelFindSheetFile(ZipArchive $zip, $sheetName)
    {
        $workbookRaw = $zip->getFromName('xl/workbook.xml');
        $relsRaw     = $zip->getFromName('xl/_rels/workbook.xml.rels');
        if ($workbookRaw === false || $relsRaw === false) return null;

        $workbookXml = simplexml_load_string($workbookRaw);
        $relsXml     = simplexml_load_string($relsRaw);
        if ($workbookXml === false || $relsXml === false) return null;

        $relTargets = [];
        foreach ($relsXml->Relationship as $rel) {
            $relTargets[(string)$rel['Id']] = (string)$rel['Target'];
        }

        $rNs = 'http://schemas.openxmlformats.org/officeDocument/2006/relationships';
        foreach ($workbookXml->sheets->sheet as $sheet) {
            if ((string)$sheet['name'] === $sheetName) {
                $attrs = $sheet->attributes($rNs);
                $rId = (string)$attrs['id'];
                if (isset($relTargets[$rId])) {
                    $target = ltrim($relTargets[$rId], '/');
                    return strpos($target, 'xl/') === 0 ? $target : 'xl/' . $target;
                }
            }
        }
        return null;
    }
}
