<?php

namespace Dao\Transacciones;

use Dao\Table;
use Dao\Store\Products;

const TRN_INSERT = "INSERT INTO transactions (usercod, trnDate, trnStatus, trnGateway, trnOrderId, trnTotal, trnCurrency, trnTotalUsd, trnRate)
    VALUES (:usercod, now(), 'PND', :trnGateway, :trnOrderId, :trnTotal, 'HNL', :trnTotalUsd, :trnRate);";
const TRN_DETALLE_INSERT = "INSERT INTO trn_items (trnId, productId, itemName, itemQty, itemPrice, itemPriceUsd)
    VALUES (:trnId, :productId, :itemName, :itemQty, :itemPrice, :itemPriceUsd);";
const TRN_SELECT_BY_ORDEN = "SELECT * FROM transactions WHERE trnOrderId = :trnOrderId and usercod = :usercod;";
const TRN_SELECT_BY_ID = "SELECT t.*, u.useremail, u.username FROM transactions t inner join usuario u on t.usercod = u.usercod WHERE t.trnId = :trnId;";
const TRN_SELECT_DETALLE = "SELECT d.*, (d.itemQty * d.itemPrice) as itemSubtotal, CONCAT('index.php?page=Catalogo_Imagen&productId=', p.productId, '&v=', COALESCE(LENGTH(p.productImg), 0)) as productImgUrl FROM trn_items d inner join products p on d.productId = p.productId WHERE d.trnId = :trnId ORDER BY d.itemName;";
const TRN_SELECT_BY_USUARIO = "SELECT t.trnId, t.trnDate, t.trnStatus, t.trnGateway, t.trnOrderId, t.trnTotal, t.trnTotalUsd, t.trnPaidAt,
    (select sum(d.itemQty) from trn_items d where d.trnId = t.trnId) as articulos
    FROM transactions t WHERE t.usercod = :usercod ORDER BY t.trnDate DESC, t.trnId DESC;";
const TRN_PAGAR = "UPDATE transactions SET trnStatus = 'PAG', trnCaptureId = :trnCaptureId, trnPayer = :trnPayer,
    trnPaidAt = now(), trnResponse = :trnResponse WHERE trnId = :trnId and trnStatus = 'PND';";
const TRN_ESTADO = "UPDATE transactions SET trnStatus = :trnStatus, trnResponse = :trnResponse WHERE trnId = :trnId and trnStatus = 'PND';";

class Transacciones extends Table
{
    public static function crearPendiente(
        int $usercod,
        string $pasarela,
        string $ordenId,
        float $total,
        float $totalUsd,
        float $tasaCambio,
        array $lineas
    ): int {
        $conn = self::getConn();
        $conn->beginTransaction();
        try {
            self::executeNonQuery(
                TRN_INSERT,
                [
                    "usercod" => $usercod,
                    "trnGateway" => $pasarela,
                    "trnOrderId" => $ordenId,
                    "trnTotal" => $total,
                    "trnTotalUsd" => $totalUsd,
                    "trnRate" => $tasaCambio
                ],
                $conn
            );
            $trnId = intval($conn->lastInsertId());
            foreach ($lineas as $linea) {
                self::executeNonQuery(
                    TRN_DETALLE_INSERT,
                    [
                        "trnId" => $trnId,
                        "productId" => intval($linea["productId"]),
                        "itemName" => $linea["productName"],
                        "itemQty" => intval($linea["crrctd"]),
                        "itemPrice" => floatval($linea["crrprc"]),
                        "itemPriceUsd" => floatval($linea["precioUsd"])
                    ],
                    $conn
                );
            }
            $conn->commit();
            return $trnId;
        } catch (\Throwable $ex) {
            $conn->rollBack();
            throw $ex;
        }
    }

    public static function getByOrdenId(string $ordenId, int $usercod)
    {
        return self::obtenerUnRegistro(TRN_SELECT_BY_ORDEN, ["trnOrderId" => $ordenId, "usercod" => $usercod]);
    }

    public static function getById(int $trnId)
    {
        return self::obtenerUnRegistro(TRN_SELECT_BY_ID, ["trnId" => $trnId]);
    }

    public static function getDetalle(int $trnId): array
    {
        return self::obtenerRegistros(TRN_SELECT_DETALLE, ["trnId" => $trnId]);
    }

    public static function getByUsuario(int $usercod): array
    {
        return self::obtenerRegistros(TRN_SELECT_BY_USUARIO, ["usercod" => $usercod]);
    }

    public static function confirmarPago(
        int $trnId,
        string $capturaId,
        string $pagadorEmail,
        string $respuesta
    ): bool {
        $conn = self::getConn();
        $conn->beginTransaction();
        try {
            $query = $conn->prepare(TRN_PAGAR);
            $query->execute(
                [
                    "trnCaptureId" => $capturaId,
                    "trnPayer" => $pagadorEmail,
                    "trnResponse" => $respuesta,
                    "trnId" => $trnId
                ]
            );
            if ($query->rowCount() === 0) {
                $conn->rollBack();
                return false;
            }
            $trn = self::obtenerUnRegistro(TRN_SELECT_BY_ID, ["trnId" => $trnId], $conn);
            foreach (self::obtenerRegistros(TRN_SELECT_DETALLE, ["trnId" => $trnId], $conn) as $linea) {
                if (!Products::descontarInventario(intval($linea["productId"]), intval($linea["itemQty"]), $conn)) {
                    error_log(sprintf("ALERTA: inventario insuficiente al confirmar trn %d producto %d", $trnId, $linea["productId"]));
                }
            }
            self::executeNonQuery(
                "DELETE FROM carretilla WHERE usercod = :usercod;",
                ["usercod" => intval($trn["usercod"])],
                $conn
            );
            $conn->commit();
            return true;
        } catch (\Throwable $ex) {
            $conn->rollBack();
            throw $ex;
        }
    }

    public static function cambiarEstado(int $trnId, string $estado, string $respuesta)
    {
        return self::executeNonQuery(
            TRN_ESTADO,
            ["trnStatus" => $estado, "trnResponse" => $respuesta, "trnId" => $trnId]
        );
    }

    private function __construct()
    {
    }
}
