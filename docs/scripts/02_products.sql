SET NAMES utf8mb4;
CREATE TABLE
    `categories` (
        `catId` int(11) NOT NULL AUTO_INCREMENT,
        `catName` varchar(80) NOT NULL,
        `catDsc` varchar(255) DEFAULT NULL,
        `catStatus` char(3) NOT NULL DEFAULT 'ACT',
        PRIMARY KEY (`catId`)
    ) ENGINE = InnoDB AUTO_INCREMENT = 1 DEFAULT CHARSET = utf8mb4;

CREATE TABLE
    `products` (
        `productId` int(11) NOT NULL AUTO_INCREMENT,
        `catId` int(11) NOT NULL,
        `productName` varchar(255) NOT NULL,
        `productDsc` text NOT NULL,
        `productPrice` decimal(10, 2) NOT NULL,
        `productImg` mediumblob,
        `productImgType` varchar(30) DEFAULT NULL,
        `productStock` int(11) NOT NULL DEFAULT 0,
        `productStatus` char(3) NOT NULL,
        PRIMARY KEY (`productId`),
        KEY `products_cat_idx` (`catId`),
        CONSTRAINT `products_cat_key` FOREIGN KEY (`catId`) REFERENCES `categories` (`catId`) ON DELETE NO ACTION ON UPDATE NO ACTION
    ) ENGINE = InnoDB AUTO_INCREMENT = 1 DEFAULT CHARSET = utf8mb4;
