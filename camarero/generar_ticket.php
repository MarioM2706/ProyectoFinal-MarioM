<?php
/** Iniciamos sesion y conectamos con la base de dqatos */
session_start();
include __DIR__ . '/../includes/conexion.php';

/** Variables */
$mesa = $_SESSION['mes'];
$idPago = $_SESSION['idpago'];

/** Mostrar todos los errores (quitar en producción) */
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/../vendor/autoload.php';

use Mike42\Escpos\Printer;
use Mike42\Escpos\PrintConnectors\NetworkPrintConnector;
use Mike42\Escpos\EscposImage;

try {

    /** Configurar impresora - Usar conexión de red */
    $ipImpresora = "127.0.0.1";  /** Cambiar a la IP de tu impresora */
    $puertoImpresora = 9100;         /** Puerto por defecto para impresoras ESC/POS */
    $connector = new NetworkPrintConnector($ipImpresora, $puertoImpresora);
    $printer = new Printer($connector);

    /** Configuración inicial de la impresora */
    $printer->setPrintLeftMargin(0);
    $printer->setJustification(Printer::JUSTIFY_CENTER);
    $printer->setTextSize(1, 1);

    /** Generar número de factura (año + mes + día + hora + minutos) */
    $num_factura = date('YmdHi');

    /** Cabecera del ticket */
    $printer->setJustification(Printer::JUSTIFY_CENTER);
    $printer->selectPrintMode(Printer::MODE_DOUBLE_WIDTH);
    $printer->text("Stark Bistro\n");
    $printer->selectPrintMode();
    $printer->text("C/ Multiverso, 334 - Ultron\n");
    $printer->text("Tel: 019283756\n");
    $printer->text("CIF: S12345678\n");
    $printer->text(str_repeat("-", 32) . "\n");

    /** Información de la factura */
    $printer->setJustification(Printer::JUSTIFY_LEFT);
    $printer->text("Factura Nº: " . $num_factura . "\n");
    $printer->text("Mesa: ".$mesa." \n");
    $printer->text("Fecha: " . date('d/m/Y H:i') . "\n");
    $printer->text(str_repeat("-", 32) . "\n\n");

    /** Cabecera de la tabla */
    $printer->text(str_repeat("=", 32) . "\n");
    $printer->text(sprintf("%-16s %3s %10s\n", "PRODUCTO", "UDS", "IMPORTE"));
    
    /** Imprimimos los detalles del ticket */
    
    /** Productos de esa cuenta, la cantidad de cada producto pedida, el importe de cada producto y el total de la cuenta */
    $consulta = "SELECT p.nombre AS producto, SUM(pr.cantidad) AS cantidad_pedida, p.precio AS precio_unitario, SUM(pr.cantidad * p.precio) AS importe_producto, SUM(SUM(pr.cantidad * p.precio)) OVER () AS base_total_cuenta
    FROM ronda r
    INNER JOIN prodronda pr ON r.codigoRonda = pr.ronda
    INNER JOIN producto p ON pr.producto = p.codProducto
    WHERE r.pago = '$idPago'
    GROUP BY p.codProducto, p.nombre, p.precio
    ORDER BY p.nombre ASC";
    $result = mysqli_query($conn, $consulta);
    echo mysqli_error($conn);
    
    /** Detalles de productos */
    
    /** Inicializamos $base_imponible y recorremos cada producto con while para imprimirlo en el ticket */
    $base_imponible = 0;
    while ($row = mysqli_fetch_array($result)) {
        $base_imponible = $row['base_total_cuenta'];
        $printer->text(sprintf("%-16s %3d %10.2f\n", substr($row['producto'], 0, 16), $row['cantidad_pedida'], $row['importe_producto']));
        }
    $printer->text(str_repeat("=", 32) . "\n");
        
    $iva = 0.10;     /** 21% IVA (en hostelería es el 10%: 0.10) */

    /** Cálculos finales */
    /** Calculamos la cuota de IVA y el total sumando el 10% a la base imponible obtenida */
    $cuota_iva = round($base_imponible * $iva, 2);
    $total = round($base_imponible + $cuota_iva, 2);

    /** Totales */
    $printer->text(str_repeat("-", 32) . "\n");
    $printer->setJustification(Printer::JUSTIFY_RIGHT);
    $printer->text(sprintf("Base Imponible: %10.2f EUR\n", $base_imponible));
    $printer->text(sprintf("IVA (%d%%): %15.2f EUR\n", $iva * 100, $cuota_iva));
    $printer->text(str_repeat("=", 32) . "\n");
    $printer->setEmphasis(true);
    $printer->text(sprintf("TOTAL: %18.2f EUR\n", $total));
    $printer->setEmphasis(false);

    /** Pie del ticket */
    $printer->setJustification(Printer::JUSTIFY_CENTER);
    $printer->text("\n");
    $printer->text("¡Gracias por su visita!\n");
    $printer->text("www.starkbistro.com\n");
    $printer->text("\n");
    $printer->text("Conserve esta factura\n");
    $printer->text("para cualquier reclamación\n");
    $printer->text("\n\n");

    /** Cortar ticket */
    $printer->cut();
    $printer->close();

    header("LOCATION:index.php");

} catch (Throwable $e) {
    echo "Error al imprimir ticket: " . get_class($e) . " - " . $e->getMessage()
       . " en " . $e->getFile() . ":" . $e->getLine();
}
?>