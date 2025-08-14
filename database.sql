CREATE TABLE users (
    UserID INT(11) AUTO_INCREMENT NOT NULL PRIMARY KEY COMMENT 'To identify user',
    Username VARCHAR(255) NOT NULL CHARACTER SET utf8 COLLATE utf8_general_ci COMMENT 'Username to login',
    `Password` VARCHAR(255) NOT NULL CHARACTER SET utf8 COLLATE utf8_general_ci COMMENT 'Password to login',
    Email VARCHAR(255) NOT NULL CHARACTER SET utf8 COLLATE utf8_general_ci,
    FullName VARCHAR(255) NOT NULL CHARACTER SET utf8 COLLATE utf8_general_ci,
    GroupID INT(11) NOT NULL DEFAULT 0 COMMENT 'Identify user groub',
    TrustStatus INT(11) NOT NULL DEFAULT 0 COMMENT 'Seller Rank',
    RegStatus INT(11) NOT NULL DEFAULT 0 COMMENT 'User Approval'
);

INSERT INTO
    users (
        Username,
        `Password`,
        Email,
        FullName,
        GroupID,
        RegStatus
    )
VALUES (
        'admin',
        SHA1('admin'),
        'admin@a.co',
        'Ali Admin',
        1,
        1
    );

ALTER TABLE users ADD UNIQUE (Username);

ALTER TABLE users
ADD COLUMN RegisteredDate DATE NOT NULL DEFAULT CURRENT_DATE;

CREATE TABLE categories (
    `ID` SMALLINT NOT NULL PRIMARY KEY AUTO_INCREMENT,
    `Name` VARCHAR(255) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL UNIQUE,
    `Description` TEXT CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
    `Ordering` INT(11) NOT NULL,
    Visibility TINYINT DEFAULT 0 NOT NULL,
    Allow_Comment TINYINT DEFAULT 0 NOT NULL,
    Allow_ads TINYINT DEFAULT 0 NOT NULL
) CHARACTER SET utf8 COLLATE utf8_general_ci;

CREATE TABLE items (
    item_ID INT(11) NOT NULL PRIMARY KEY AUTO_INCREMENT,
    `Name` VARCHAR(255) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
    `Description` TEXT CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
    Price VARCHAR(255) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
    Add_Date DATE NOT NULL,
    Country_Made VARCHAR(255) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
    `Image` VARCHAR(255) NOT NULL,
    `Status` VARCHAR(255) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
    Cat_ID SMALLINT NOT NULL,
    Member_ID INT(11) NOT NULL
) CHARACTER SET utf8 COLLATE utf8_general_ci;

ALTER TABLE items
MODIFY COLUMN Add_Date DATE NOT NULL DEFAULT CURRENT_DATE;

ALTER TABLE items
ADD CONSTRAINT members_fk FOREIGN KEY (Member_ID) REFERENCES users (UserID) ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE items
ADD CONSTRAINT categories_fk FOREIGN KEY (Cat_ID) REFERENCES categories (`ID`) ON DELETE CASCADE ON UPDATE CASCADE;

CREATE TABLE `comments`(
  comment_id INT(11) NOT NULL PRIMARY KEY AUTO_INCREMENT,
  `comment` TEXT CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `status` TINYINT NOT NULL,
  comment_date DATE NOT NULL,
  item_id INT(11) NOT NULL,
  `user_id` INT(11) NOT NULL
) CHARACTER SET utf8 COLLATE utf8_general_ci;

ALTER TABLE `comments` ADD CONSTRAINT item_fk FOREIGN KEY (item_id) REFERENCES items (item_ID) ON DELETE CASCADE ON UPDATE CASCADE;
ALTER TABLE `comments` ADD CONSTRAINT user_fk FOREIGN KEY (`user_id`) REFERENCES users (UserID) ON DELETE CASCADE ON UPDATE CASCADE;


ALTER TABLE categories
ADD COLUMN parent INT(11) NOT NULL AFTER `Description`;

ALTER TABLE items
ADD COLUMN tags VARCHAR(255) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL;

ALTER TABLE users
ADD COLUMN profile_image VARCHAR(255) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL;