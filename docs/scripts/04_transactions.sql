SET NAMES utf8mb4;
CREATE TABLE
    `transactions` (
        `trnId` bigint(18) NOT NULL AUTO_INCREMENT,
        `usercod` bigint(10) NOT NULL,
        `trnDate` datetime NOT NULL,
        `trnStatus` char(3) NOT NULL DEFAULT 'PND',
        `trnGateway` varchar(20) NOT NULL,
        `trnOrderId` varchar(64) NOT NULL,
        `trnCaptureId` varchar(64) DEFAULT NULL,
        `trnTotal` decimal(12, 2) NOT NULL,
        `trnCurrency` char(3) NOT NULL DEFAULT 'HNL',
        `trnTotalUsd` decimal(12, 2) NOT NULL,
        `trnRate` decimal(10, 4) NOT NULL,
        `trnPayer` varchar(128) DEFAULT NULL,
        `trnPaidAt` datetime DEFAULT NULL,
        `trnResponse` mediumtext,
        PRIMARY KEY (`trnId`),
        UNIQUE KEY `trnOrderId_UNIQUE` (`trnOrderId`),
        KEY `trn_usuario_idx` (`usercod`, `trnDate`),
        CONSTRAINT `trn_usuario_key` FOREIGN KEY (`usercod`) REFERENCES `usuario` (`usercod`) ON DELETE NO ACTION ON UPDATE NO ACTION
    ) ENGINE = InnoDB AUTO_INCREMENT = 1000 DEFAULT CHARSET = utf8mb4;

CREATE TABLE
    `trn_items` (
        `trnId` bigint(18) NOT NULL,
        `productId` int(11) NOT NULL,
        `itemName` varchar(255) NOT NULL,
        `itemQty` int(5) NOT NULL,
        `itemPrice` decimal(12, 2) NOT NULL,
        `itemPriceUsd` decimal(12, 2) NOT NULL,
        PRIMARY KEY (`trnId`, `productId`),
        KEY `items_product_idx` (`productId`),
        CONSTRAINT `items_trn_key` FOREIGN KEY (`trnId`) REFERENCES `transactions` (`trnId`) ON DELETE NO ACTION ON UPDATE NO ACTION,
        CONSTRAINT `items_product_key` FOREIGN KEY (`productId`) REFERENCES `products` (`productId`) ON DELETE NO ACTION ON UPDATE NO ACTION
    ) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4;
