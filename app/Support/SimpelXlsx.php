<?php

namespace App\Support;

use ZipArchive;

class SimpelXlsx
{
    public static function download(string $filename, array $rows)
    {
        $path = tempnam(sys_get_temp_dir(), 'xlsx');
        $zip = new ZipArchive();
        $zip->open($path, ZipArchive::OVERWRITE);

        $head = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>';
        $main = 'http://schemas.openxmlformats.org/spreadsheetml/2006/main';
        $rel  = 'http://schemas.openxmlformats.org/officeDocument/2006/relationships';
        $pkg  = 'http://schemas.openxmlformats.org/package/2006/relationships';
        $type = 'application/vnd.openxmlformats-officedocument.spreadsheetml';

        $zip->addFromString('[Content_Types].xml', $head
            . '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            . '<Default Extension="xml" ContentType="application/xml"/>'
            . '<Override PartName="/xl/workbook.xml" ContentType="' . $type . '.sheet.main+xml"/>'
            . '<Override PartName="/xl/worksheets/sheet1.xml" ContentType="' . $type . '.worksheet+xml"/>'
            . '</Types>');

        $zip->addFromString('_rels/.rels', $head
            . '<Relationships xmlns="' . $pkg . '">'
            . '<Relationship Id="rId1" Type="' . $rel . '/officeDocument" Target="xl/workbook.xml"/>'
            . '</Relationships>');

        $zip->addFromString('xl/workbook.xml', $head
            . '<workbook xmlns="' . $main . '" xmlns:r="' . $rel . '">'
            . '<sheets><sheet name="Laporan" sheetId="1" r:id="rId1"/></sheets></workbook>');

        $zip->addFromString('xl/_rels/workbook.xml.rels', $head
            . '<Relationships xmlns="' . $pkg . '">'
            . '<Relationship Id="rId1" Type="' . $rel . '/worksheet" Target="worksheets/sheet1.xml"/>'
            . '</Relationships>');

        $data = '';
        foreach ($rows as $row) {
            $data .= '<row>';
            foreach ($row as $value) {
                if (is_int($value) || is_float($value)) {
                    $data .= '<c><v>' . $value . '</v></c>';
                } else {
                    $data .= '<c t="inlineStr"><is><t>'
                        . htmlspecialchars((string) $value, ENT_XML1 | ENT_QUOTES, 'UTF-8')
                        . '</t></is></c>';
                }
            }
            $data .= '</row>';
        }

        $zip->addFromString('xl/worksheets/sheet1.xml', $head
            . '<worksheet xmlns="' . $main . '">'
            . '<sheetFormatPr defaultColWidth="22" defaultRowHeight="15"/>'
            . '<sheetData>' . $data . '</sheetData></worksheet>');

        $zip->close();

        return response()->download($path, $filename, [
            'Content-Type' => $type . '.sheet',
        ])->deleteFileAfterSend(true);
    }
}