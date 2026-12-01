DROP SEQUENCE IF EXISTS {prefix}_settings_setting_id_seq CASCADE;
CREATE SEQUENCE {prefix}_settings_setting_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


DROP TABLE IF EXISTS "{prefix}_settings" CASCADE;
CREATE TABLE IF NOT EXISTS "{prefix}_settings" (
    setting_id bigint DEFAULT nextval('{prefix}_settings_setting_id_seq') NOT NULL,
    ent_type character(3) NOT NULL,
    ent_id bigint NOT NULL,
    sys_name character(32) NOT NULL,
    floatv FLOAT DEFAULT NULL,
    stringv text DEFAULT NULL,
    datetimev timestamp without time zone NULL DEFAULT NULL,
    PRIMARY KEY (setting_id)
) WITH (oids = false);
