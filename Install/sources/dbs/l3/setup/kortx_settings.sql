DROP TABLE IF EXISTS "{prefix}_settings";
CREATE TABLE IF NOT EXISTS "{prefix}_settings" (
    "setting_id" INTEGER PRIMARY KEY NOT NULL,
    "ent_type" TEXT,
    "ent_id" INTEGER NOT NULL,
    "sys_name" TEXT NOT NULL,
    "floatv" REAL DEFAULT NULL,
    "stringv" TEXT DEFAULT NULL,
    "datetimev" TEXT DEFAULT NULL,
) STRICT;