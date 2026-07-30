<?php
/**
 * excel_writer.php
 * ---------------------------------------------------------------
 * Writes data BACK into profile-bidder data.xlsx.
 *
 * Strategy: whenever bidders/profiles change in the browser, the
 * frontend sends the FULL current array to a save_*.php endpoint.
 * That endpoint rebuilds the target sheet's XML from scratch and
 * swaps it into the existing .xlsx zip (xl/worksheets/sheetN.xml),
 * leaving every other part of the file (styles, other sheet,
 * workbook.xml, etc.) untouched.
 *
 * Rebuilding the whole sheet on every save — instead of patching
 * individual cells — is what keeps this safe: there is no risk of
 * duplicate/mismatched rows or a half-written file.
 *
 * Requires excel_data.php to already be loaded (uses its
 * excelFindSheetFile() helper to locate the right sheetN.xml).
 * ---------------------------------------------------------------
 */

if (!function_exists('excelWriteSheet')) {

    /**
     * Overwrite a worksheet's data.
     *
     * @param string $filePath Path to the .xlsx file
     * @param string $sheetName e.g. 'Bidders' or 'Profiles'
     * @param array  $headers  Ordered column header names, e.g. ['Bidder ID','Name',...]
     * @param array  $rows     List of rows; each row is an ordered array matching $headers
     * @return bool
     */
    function excelWriteSheet($filePath, $sheetName, $headers, $rows)
    {
        if (!file_exists($filePath) || !class_exists('ZipArchive')) {
            return false;
        }

        $zip = new ZipArchive();
        if ($zip->open($filePath) !== true) {
            return false;
        }

        $sheetFile = excelFindSheetFile($zip, $sheetName);
        if (!$sheetFile) {
            $zip->close();
            return false;
        }

        $xml = excelBuildSheetXml($headers, $rows);
        $ok  = $zip->addFromString($sheetFile, $xml);
        $zip->close();

        return $ok;
    }

    /**
     * Build a full <worksheet> XML document for the given headers + rows.
     * Uses inline strings (t="inlineStr") for text so sharedStrings.xml
     * never needs to be touched.
     */
    function excelBuildSheetXml($headers, $rows)
    {
        $lastCol = excelColumnLetter(count($headers));
        $lastRow = count($rows) + 1;

        $xml  = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>' . "\n";
        $xml .= '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">';
        $xml .= '<dimension ref="A1:' . $lastCol . $lastRow . '"/>';
        $xml .= '<sheetData>';
        $xml .= excelBuildRowXml(1, $headers);

        $r = 2;
        foreach ($rows as $row) {
            $xml .= excelBuildRowXml($r, $row);
            $r++;
        }

        $xml .= '</sheetData></worksheet>';
        return $xml;
    }

    /**
     * Build one <row> element. Numbers are written as plain numeric
     * cells; everything else as an inline string cell.
     */
    function excelBuildRowXml($rowIndex, $values)
    {
        $xml = '<row r="' . $rowIndex . '">';
        $col = 1;

        foreach ($values as $val) {
            $ref = excelColumnLetter($col) . $rowIndex;

            $isPlainNumber = is_numeric($val)
                && $val !== ''
                && !preg_match('/^0[0-9]/', (string)$val); // avoid mangling things like "0300"

            if ($isPlainNumber) {
                $xml .= '<c r="' . $ref . '"><v>' . htmlspecialchars((string)$val, ENT_XML1) . '</v></c>';
            } else {
                $safe = htmlspecialchars((string)$val, ENT_XML1 | ENT_QUOTES, 'UTF-8');
                $xml .= '<c r="' . $ref . '" t="inlineStr"><is><t xml:space="preserve">' . $safe . '</t></is></c>';
            }
            $col++;
        }

        $xml .= '</row>';
        return $xml;
    }

    /**
     * Convert a 1-based column number to its spreadsheet letter (1 -> A, 27 -> AA).
     */
    function excelColumnLetter($num)
    {
        $letter = '';
        while ($num > 0) {
            $mod = ($num - 1) % 26;
            $letter = chr(65 + $mod) . $letter;
            $num = intval(($num - $mod) / 26);
        }
        return $letter;
    }
}
