<?php
declare(strict_types=1);
require_once __DIR__ . '/../TemplateMethod/TicketTemplate.php';

final class TicketPdfAdapter {
    private const ANCHO = 226.77;
    private const MARGEN = 18.0;
    private const CARACTERES_POR_LINEA = 38;
    private const LINEAS_POR_PAGINA = 60;
    private const INTERLINEADO = 11.0;

    public function __construct(private TicketTemplate $ticket) {}

    public function generar(array $comanda, array $lineas): string {
        $texto = $this->ticket->generar($comanda, $lineas);
        if (!function_exists('iconv')) {
            throw new RuntimeException('Se requiere la extensión iconv para generar el PDF.');
        }
        $textoPdf = iconv('UTF-8', 'Windows-1252//TRANSLIT', $texto);
        if ($textoPdf === false) {
            throw new RuntimeException('No se pudo convertir el contenido del ticket para el PDF.');
        }

        $textoPdf = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/', ' ', $textoPdf);
        if ($textoPdf === null) {
            throw new RuntimeException('No se pudo preparar el contenido del ticket para el PDF.');
        }

        $lineasPdf = [];
        foreach (explode("\n", str_replace("\r", '', $textoPdf)) as $linea) {
            foreach (explode("\n", wordwrap($linea, self::CARACTERES_POR_LINEA, "\n", true)) as $lineaAjustada) {
                $lineasPdf[] = $lineaAjustada;
            }
        }
        $paginas = array_chunk($lineasPdf ?: [''], self::LINEAS_POR_PAGINA);
        $objetos = [
            1 => '<< /Type /Catalog /Pages 2 0 R >>',
            3 => '<< /Type /Font /Subtype /Type1 /BaseFont /Courier /Encoding /WinAnsiEncoding >>',
        ];
        $referenciasPaginas = [];

        foreach ($paginas as $indice => $lineasPagina) {
            $idPagina = 4 + ($indice * 2);
            $idContenido = $idPagina + 1;
            $altoPagina = max(120.0, count($lineasPagina) * self::INTERLINEADO + 48.0);
            $altoPdf = number_format($altoPagina, 2, '.', '');
            $referenciasPaginas[] = $idPagina . ' 0 R';

            $contenido = '';
            foreach ($lineasPagina as $numeroLinea => $linea) {
                $y = $altoPagina - 24.0 - ($numeroLinea * self::INTERLINEADO);
                $contenido .= 'BT /F1 8 Tf 1 0 0 1 ' . self::MARGEN . ' '
                    . number_format($y, 2, '.', '') . ' Tm ('
                    . $this->escaparCadenaPdf($linea) . ") Tj ET\n";
            }

            $objetos[$idPagina] = '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 '
                . self::ANCHO . ' ' . $altoPdf
                . '] /Resources << /Font << /F1 3 0 R >> >> /Contents '
                . $idContenido . ' 0 R >>';
            $objetos[$idContenido] = "<< /Length " . strlen($contenido)
                . " >>\nstream\n" . $contenido . "endstream";
        }

        $objetos[2] = '<< /Type /Pages /Kids [' . implode(' ', $referenciasPaginas)
            . '] /Count ' . count($paginas) . ' >>';
        ksort($objetos);

        $pdf = "%PDF-1.4\n";
        $desplazamientos = [0];
        foreach ($objetos as $id => $objeto) {
            $desplazamientos[$id] = strlen($pdf);
            $pdf .= $id . " 0 obj\n" . $objeto . "\nendobj\n";
        }

        $desplazamientoXref = strlen($pdf);
        $cantidadObjetos = count($objetos) + 1;
        $pdf .= "xref\n0 " . $cantidadObjetos . "\n";
        $pdf .= "0000000000 65535 f \n";
        for ($id = 1; $id < $cantidadObjetos; $id++) {
            $pdf .= sprintf('%010d 00000 n ', $desplazamientos[$id]) . "\n";
        }
        $pdf .= "trailer\n<< /Size " . $cantidadObjetos . " /Root 1 0 R >>\n"
            . "startxref\n" . $desplazamientoXref . "\n%%EOF";

        return $pdf;
    }

    private function escaparCadenaPdf(string $texto): string {
        return str_replace(
            ["\\", "(", ")"],
            ["\\\\", "\\(", "\\)"],
            $texto
        );
    }
}
