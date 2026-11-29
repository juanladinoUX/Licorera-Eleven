<?php

namespace App\Support;

/**
 * PDF A4 corporativo sin dependencias de Composer.
 * - Tipografías PDF base Helvetica (WinAnsi para acentos en español).
 * - Logo JPEG incluido desde public/imgs/eleven-reporte-logo.jpg.
 * - Pagina automáticamente las filas y repite los encabezados.
 * Nunca interpreta HTML, JavaScript ni texto como instrucciones PDF.
 */
final class ElevenReportPdf
{
    private const WIDTH = 595;
    private const HEIGHT = 842;

    /** @param array<int, array{label:string,width:int}> $columns
     *  @param array<int, array<int,string|int|float|null>> $rows
     */
    public static function build(string $title, string $description, array $columns, array $rows, array $summary): string
    {
        if (array_sum(array_column($columns, 'width')) > 500) {
            throw new \InvalidArgumentException('Las columnas del PDF exceden el ancho disponible.');
        }
        $groups = array_chunk($rows, 21);
        if (!$groups) $groups = [[]];
        $logo = public_path('imgs/eleven-reporte-logo.jpg');
        if (!is_file($logo)) throw new \RuntimeException('No se encontró el emblema corporativo.');
        $jpeg = file_get_contents($logo);
        [$iw, $ih] = getimagesize($logo);

        // Reservas: catálogo, índice de páginas, fuentes y emblema.
        $objects = ['', '', '',
            '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica /Encoding /WinAnsiEncoding >>',
            '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold /Encoding /WinAnsiEncoding >>',
            "<< /Type /XObject /Subtype /Image /Width $iw /Height $ih /ColorSpace /DeviceRGB /BitsPerComponent 8 /Filter /DCTDecode /Length ".strlen($jpeg)." >>\nstream\n".$jpeg."\nendstream",
        ];
        $pages = [];
        $totalPages = count($groups);
        foreach ($groups as $pageIndex => $group) {
            $content = self::drawPage($title, $description, $columns, $group, $summary, $pageIndex+1, $totalPages);
            $streamId = count($objects);
            $objects[] = '<< /Length '.strlen($content)." >>\nstream\n".$content."\nendstream";
            $pageId = count($objects);
            $pages[] = $pageId;
            $objects[] = '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Resources << /Font << /F1 3 0 R /F2 4 0 R >> /XObject << /Logo 5 0 R >> >> /Contents '.$streamId.' 0 R >>';
        }
        $objects[1] = '<< /Type /Catalog /Pages 2 0 R >>';
        $objects[2] = '<< /Type /Pages /Kids ['.implode(' ',array_map(fn($id) => $id.' 0 R',$pages)).'] /Count '.count($pages).' >>';
        $pdf = "%PDF-1.4\n%\xE2\xE3\xCF\xD3\n";
        $offsets = [0];
        foreach ($objects as $i => $object) {
            if ($i === 0) continue;
            $offsets[$i] = strlen($pdf);
            $pdf .= $i." 0 obj\n".$object."\nendobj\n";
        }
        $startXref = strlen($pdf);
        $pdf .= "xref\n0 ".count($objects)."\n0000000000 65535 f \n";
        for ($i = 1; $i < count($objects); $i++) {
            $pdf .= sprintf('%010d 00000 n ', $offsets[$i])."\n";
        }
        $pdf .= "trailer\n<< /Size ".count($objects)." /Root 1 0 R >>\nstartxref\n".$startXref."\n%%EOF\n";
        return $pdf;
    }

    private static function drawPage(string $title, string $description, array $columns, array $rows, array $summary, int $number, int $pages): string
    {
        $c = [];
        // Fondo crema pálido y encabezado vino oscuro, con acento dorado.
        self::fill($c, 0, 0, 595, 842, [0.991, 0.983, 0.963]);
        self::fill($c, 0, 741, 595, 101, [0.140, 0.079, 0.111]);
        self::fill($c, 0, 738, 595, 4, [0.978, 0.804, 0.300]);
        $c[] = 'q 60 0 0 50 39 765 cm /Logo Do Q';
        self::text($c, 'ELEVEN', 109, 794, 24, true, [0.990,0.816,0.329]);
        self::text($c, 'DELI & DRINKS · INFORME CORPORATIVO', 111, 774, 9, true, [0.983,0.920,0.792]);
        self::text($c, strtoupper($title), 46, 708, 19, true, [0.268,0.117,0.163]);
        self::text($c, self::fit($description, 106), 47, 689, 9, false, [0.422,0.380,0.380]);
        self::text($c, 'Generado: '.date('d/m/Y H:i').' · Moneda: COP', 47, 673, 8, false, [0.55,0.47,0.46]);
        self::fill($c, 45, 615, 505, 43, [0.970,0.932,0.847]);
        self::text($c, self::fit(implode('    |    ', $summary), 94), 58, 633, 10, true, [0.29,0.16,0.18]);
        self::fill($c, 45, 581, 505, 25, [0.267,0.122,0.172]);
        $x = 49;
        foreach ($columns as $column) {
            self::text($c, self::fit($column['label'], (int) ($column['width']/5)), $x, 589, 8, true, [1,0.94,0.81]);
            $x += $column['width'];
        }
        if (!$rows) self::text($c, 'No hay registros para los filtros elegidos.', 50, 551, 10, false, [0.42,0.34,0.36]);
        foreach ($rows as $i => $row) {
            $y = 560 - $i * 23;
            if ($i % 2 === 0) self::fill($c, 45, $y-7, 505, 23, [1,1,1]);
            $x = 49;
            foreach ($columns as $index => $col) {
                $raw = (string)($row[$index] ?? '');
                $chars = max(2,(int)(($col['width']-9)/4.15));
                self::text($c, self::fit($raw, $chars), $x, $y, 8, false, [0.29,0.23,0.25]);
                $x += $col['width'];
            }
            self::fill($c, 45, $y-8, 505, .45, [0.93,0.89,0.84]);
        }
        self::fill($c, 45, 60, 505, 1, [0.88,0.75,0.48]);
        self::text($c, 'ELEVEN · Informe administrativo de uso académico · No es factura ni comprobante fiscal.', 46, 44, 8, false, [0.53,0.44,0.44]);
        self::text($c, 'Página '.$number.' de '.$pages, 474, 28, 8, true, [0.34,0.22,0.26]);
        return implode("\n", $c)."\n";
    }

    private static function fill(array &$c, float $x, float $y, float $w, float $h, array $rgb): void
    {
        $c[] = sprintf('%.3F %.3F %.3F rg %.2F %.2F %.2F %.2F re f', ...array_merge($rgb, [$x, $y, $w, $h]));
    }

    private static function text(array &$c, string $text, float $x, float $y, int $size, bool $bold, array $rgb): void
    {
        $string = @iconv('UTF-8', 'Windows-1252//TRANSLIT//IGNORE', $text);
        if ($string === false) $string = preg_replace('/[^\x20-\x7E]/', '?', $text) ?? '';
        $string = str_replace(['\\','(',')',"\r","\n"], ['\\\\','\\(', '\\)', ' ', ' '], $string);
        $font = $bold ? '/F2' : '/F1';
        $c[] = sprintf('%.3F %.3F %.3F rg BT %s %d Tf %.2F %.2F Td (%s) Tj ET', ...array_merge($rgb, [$font, $size, $x, $y, $string]));
    }

    private static function fit(string $value, int $length): string
    {
        $value = preg_replace('/\s+/u', ' ', trim($value)) ?? '';
        $chars = preg_split('//u', $value, -1, PREG_SPLIT_NO_EMPTY) ?: [];
        if (count($chars) <= $length) return $value;
        return implode('', array_slice($chars, 0, max(1,$length-3))).'...';
    }
}
