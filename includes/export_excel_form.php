<?php

function formUnduhExcel(string $jenis, array $input): string
{
    $html = '<form method="post" action="export_excel.php" class="mt-4">';
    $html .= '<input type="hidden" name="kalkulator" value="' . e($jenis) . '">';

    foreach ($input as $nama => $nilai) {
        $html .= fieldTersembunyiExcel((string) $nama, $nilai);
    }

    $html .= '<button type="submit" class="w-full rounded-xl border border-emerald-700 bg-white px-4 py-3 text-sm font-bold text-emerald-800 hover:bg-emerald-50 transition-colors">Unduh Excel</button>';
    $html .= '</form>';

    return $html;
}

function fieldTersembunyiExcel(string $nama, $nilai): string
{
    if (is_array($nilai)) {
        $html = '';
        foreach ($nilai as $kunci => $item) {
            $html .= fieldTersembunyiExcel($nama . '[' . $kunci . ']', $item);
        }
        return $html;
    }

    if (is_scalar($nilai)) {
        return '<input type="hidden" name="' . e($nama) . '" value="' . e($nilai) . '">';
    }

    return '';
}
