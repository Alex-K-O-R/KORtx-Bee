DROP TABLE IF EXISTS "{prefix}_settings" CASCADE;
CREATE TABLE IF NOT EXISTS "{prefix}_settings" (
    setting_id bigint unsigned AUTO_INCREMENT NOT NULL,
    ent_type varchar(3) NOT NULL,
    ent_id bigint unsigned NOT NULL,
    sys_name varchar(32) NOT NULL,
    floatv DOUBLE DEFAULT NULL,
    stringv TEXT DEFAULT NULL,
    datetimev datetime NULL DEFAULT NULL,
    PRIMARY KEY (setting_id)
);