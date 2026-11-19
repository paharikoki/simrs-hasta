-- Migrasi audit trail lengkap: PPA dan Penunjang.
-- Mendukung instalasi baru dan upgrade dari versi audit sebelumnya.
-- Database sumber : esirs_rshasta
-- Database audit  : esirs_rshasta_genlogs

CREATE DATABASE IF NOT EXISTS esirs_rshasta_genlogs;

CREATE TABLE IF NOT EXISTS esirs_rshasta_genlogs.audit_logs_ppa (
    ID BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    USER_ID VARCHAR(50) NULL,
    ACTION VARCHAR(20) NOT NULL,
    CONTROLLER VARCHAR(50) NOT NULL,
    METHOD_NAME VARCHAR(100) NOT NULL,
    SOURCE_TABLE VARCHAR(100) NULL,
    RECORD_KEY LONGTEXT NULL,
    OLD_DATA LONGTEXT NULL,
    NEW_DATA LONGTEXT NULL,
    IDXPASIEN VARCHAR(50) NULL,
    IDXDAFTAR VARCHAR(50) NULL,
    IP_ADDRESS VARCHAR(45) NULL,
    URL TEXT NULL,
    CREATED_AT DATETIME NOT NULL,
    INDEX idx_idxpasien (IDXPASIEN),
    INDEX idx_idxdaftar (IDXDAFTAR),
    INDEX idx_user (USER_ID),
    INDEX idx_method (METHOD_NAME),
    INDEX idx_source_table (SOURCE_TABLE),
    INDEX idx_created (CREATED_AT)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS esirs_rshasta_genlogs.audit_logs_penunjang (
    ID BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    USER_ID VARCHAR(50) NULL,
    ACTION VARCHAR(20) NOT NULL,
    CONTROLLER VARCHAR(50) NOT NULL,
    METHOD_NAME VARCHAR(100) NOT NULL,
    SOURCE_TABLE VARCHAR(100) NULL,
    RECORD_KEY LONGTEXT NULL,
    OLD_DATA LONGTEXT NULL,
    NEW_DATA LONGTEXT NULL,
    IDXPASIEN VARCHAR(50) NULL,
    IDXDAFTAR VARCHAR(50) NULL,
    IP_ADDRESS VARCHAR(45) NULL,
    URL TEXT NULL,
    CREATED_AT DATETIME NOT NULL,
    INDEX idx_idxpasien (IDXPASIEN),
    INDEX idx_idxdaftar (IDXDAFTAR),
    INDEX idx_user (USER_ID),
    INDEX idx_method (METHOD_NAME),
    INDEX idx_source_table (SOURCE_TABLE),
    INDEX idx_created (CREATED_AT)
) ENGINE=InnoDB;

-- Upgrade aman jika tabel dibuat oleh migrasi versi sebelumnya.
ALTER TABLE esirs_rshasta_genlogs.audit_logs_ppa
    ADD COLUMN IF NOT EXISTS SOURCE_TABLE VARCHAR(100) NULL AFTER METHOD_NAME,
    ADD COLUMN IF NOT EXISTS RECORD_KEY LONGTEXT NULL AFTER SOURCE_TABLE,
    ADD COLUMN IF NOT EXISTS OLD_DATA LONGTEXT NULL AFTER RECORD_KEY,
    ADD COLUMN IF NOT EXISTS NEW_DATA LONGTEXT NULL AFTER OLD_DATA,
    ADD INDEX IF NOT EXISTS idx_source_table (SOURCE_TABLE),
    DROP COLUMN IF EXISTS USERNAME,
    DROP COLUMN IF EXISTS PAYLOAD;

ALTER TABLE esirs_rshasta_genlogs.audit_logs_penunjang
    ADD COLUMN IF NOT EXISTS SOURCE_TABLE VARCHAR(100) NULL AFTER METHOD_NAME,
    ADD COLUMN IF NOT EXISTS RECORD_KEY LONGTEXT NULL AFTER SOURCE_TABLE,
    ADD COLUMN IF NOT EXISTS OLD_DATA LONGTEXT NULL AFTER RECORD_KEY,
    ADD COLUMN IF NOT EXISTS NEW_DATA LONGTEXT NULL AFTER OLD_DATA,
    ADD INDEX IF NOT EXISTS idx_source_table (SOURCE_TABLE),
    DROP COLUMN IF EXISTS USERNAME,
    DROP COLUMN IF EXISTS PAYLOAD;

-- Konfigurasi tabel yang diaudit. Tambah tabel baru di sini, bukan di procedure.
CREATE TABLE IF NOT EXISTS esirs_rshasta_genlogs.audit_trigger_tables (
    SOURCE_TABLE VARCHAR(100) PRIMARY KEY,
    IS_ACTIVE TINYINT(1) NOT NULL DEFAULT 1,
    CREATED_AT DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT IGNORE INTO esirs_rshasta_genlogs.audit_trigger_tables (SOURCE_TABLE) VALUES
('m_radiologi_template'),
('no_penunjang'),
('tmp_cartorderlab'),
('tmp_cartorderpa'),
('tmp_cartorderrad'),
('t_admission'),
('t_asuhan_gizi'),
('t_billing'),
('t_cppt_ranap'),
('t_cppt_tindakan'),
('t_detail_diagnosadanterapi'),
('t_detail_diagnosakep'),
('t_detail_diagnosakep_bidan'),
('t_detail_diagnosakep_bidan_ranap'),
('t_detail_diagnosakep_ranap'),
('t_detail_diagnosakep_ranap_2'),
('t_detail_diagnosaterapi_ranap'),
('t_diagnosadanterapi'),
('t_diagnosakeb_implementasi'),
('t_diagnosakep'),
('t_diagnosakep_implementasi'),
('t_diagnosakep_ranap'),
('t_diagnosaterapi_ranap'),
('t_diagnosa_images'),
('t_diet_khusus'),
('t_discharge'),
('t_edukasi_pasien'),
('t_edukasi_pasien_detail'),
('t_evaluasi_mpp'),
('t_hasillab'),
('t_hasillab_detail'),
('t_hasilpa'),
('t_history_ranap'),
('t_konsul_ranap'),
('t_lembar_observasi'),
('t_mpp'),
('t_okupasi_terapi'),
('t_orderadmission'),
('t_orderlab'),
('t_orderpa'),
('t_order_operasi'),
('t_pemberian_obat'),
('t_pemeriksaan_ttv'),
('t_pencatatan_tindakan'),
('t_pendaftaran'),
('t_pendaftaran_iso'),
('t_penunjang_lainnya'),
('t_persalinan'),
('t_persiapan_ok'),
('t_ppi'),
('t_radiologi'),
('t_radiologi_expertise'),
('t_resep_kacamata'),
('t_resumemedis_ranap'),
('t_skd_istirahat'),
('t_skd_kelahiran'),
('t_skd_kematian'),
('t_skd_sehatfisik'),
('t_terapi_obat'),
('t_terapi_obat_racikan'),
('t_terapi_wicara'),
('t_terminal'),
('t_transfer_internal');

-- t_billing_detail sengaja tidak dimasukkan ke konfigurasi.

DELIMITER $$

DROP PROCEDURE IF EXISTS esirs_rshasta.refresh_audit_snapshot_triggers$$
CREATE PROCEDURE esirs_rshasta.refresh_audit_snapshot_triggers()
BEGIN
    DECLARE done INT DEFAULT 0;
    DECLARE source_table VARCHAR(100);
    DECLARE source_active TINYINT(1);
    DECLARE new_json LONGTEXT;
    DECLARE old_json LONGTEXT;
    DECLARE new_key LONGTEXT;
    DECLARE old_key LONGTEXT;
    DECLARE trigger_sql LONGTEXT;

    DECLARE table_cursor CURSOR FOR
        SELECT c.SOURCE_TABLE, c.IS_ACTIVE
        FROM esirs_rshasta_genlogs.audit_trigger_tables c
        INNER JOIN information_schema.TABLES t
            ON t.TABLE_SCHEMA = 'esirs_rshasta' AND t.TABLE_NAME = c.SOURCE_TABLE
        ORDER BY c.SOURCE_TABLE;
    DECLARE CONTINUE HANDLER FOR NOT FOUND SET done = 1;

    SET SESSION group_concat_max_len = 16777216;

    OPEN table_cursor;
    table_loop: LOOP
        FETCH table_cursor INTO source_table, source_active;
        IF done = 1 THEN
            LEAVE table_loop;
        END IF;

        SET @drop_sql = CONCAT('DROP TRIGGER IF EXISTS esirs_rshasta.`audit_ai_', source_table, '`');
        PREPARE statement FROM @drop_sql; EXECUTE statement; DEALLOCATE PREPARE statement;
        SET @drop_sql = CONCAT('DROP TRIGGER IF EXISTS esirs_rshasta.`audit_au_', source_table, '`');
        PREPARE statement FROM @drop_sql; EXECUTE statement; DEALLOCATE PREPARE statement;
        SET @drop_sql = CONCAT('DROP TRIGGER IF EXISTS esirs_rshasta.`audit_ad_', source_table, '`');
        PREPARE statement FROM @drop_sql; EXECUTE statement; DEALLOCATE PREPARE statement;

        IF source_active = 0 THEN
            ITERATE table_loop;
        END IF;

        SELECT CONCAT('JSON_OBJECT(', GROUP_CONCAT(
                   CONCAT(QUOTE(COLUMN_NAME), ', ',
                       CASE
                           WHEN DATA_TYPE IN ('binary', 'varbinary', 'tinyblob', 'blob', 'mediumblob', 'longblob', 'geometry')
                               THEN CONCAT('HEX(NEW.`', REPLACE(COLUMN_NAME, '`', '``'), '`)')
                           ELSE CONCAT('NEW.`', REPLACE(COLUMN_NAME, '`', '``'), '`')
                       END)
                   ORDER BY ORDINAL_POSITION SEPARATOR ', '
               ), ')')
        INTO new_json
        FROM information_schema.COLUMNS
        WHERE TABLE_SCHEMA = 'esirs_rshasta' AND TABLE_NAME = source_table;

        SELECT CONCAT('JSON_OBJECT(', GROUP_CONCAT(
                   CONCAT(QUOTE(COLUMN_NAME), ', ',
                       CASE
                           WHEN DATA_TYPE IN ('binary', 'varbinary', 'tinyblob', 'blob', 'mediumblob', 'longblob', 'geometry')
                               THEN CONCAT('HEX(OLD.`', REPLACE(COLUMN_NAME, '`', '``'), '`)')
                           ELSE CONCAT('OLD.`', REPLACE(COLUMN_NAME, '`', '``'), '`')
                       END)
                   ORDER BY ORDINAL_POSITION SEPARATOR ', '
               ), ')')
        INTO old_json
        FROM information_schema.COLUMNS
        WHERE TABLE_SCHEMA = 'esirs_rshasta' AND TABLE_NAME = source_table;

        SELECT COALESCE(CONCAT('JSON_OBJECT(', GROUP_CONCAT(
                   CONCAT(QUOTE(k.COLUMN_NAME), ', NEW.`', REPLACE(k.COLUMN_NAME, '`', '``'), '`')
                   ORDER BY k.ORDINAL_POSITION SEPARATOR ', '
               ), ')'), 'JSON_OBJECT()')
        INTO new_key
        FROM information_schema.KEY_COLUMN_USAGE k
        WHERE k.TABLE_SCHEMA = 'esirs_rshasta'
          AND k.TABLE_NAME = source_table
          AND k.CONSTRAINT_NAME = 'PRIMARY';

        SELECT COALESCE(CONCAT('JSON_OBJECT(', GROUP_CONCAT(
                   CONCAT(QUOTE(k.COLUMN_NAME), ', OLD.`', REPLACE(k.COLUMN_NAME, '`', '``'), '`')
                   ORDER BY k.ORDINAL_POSITION SEPARATOR ', '
               ), ')'), 'JSON_OBJECT()')
        INTO old_key
        FROM information_schema.KEY_COLUMN_USAGE k
        WHERE k.TABLE_SCHEMA = 'esirs_rshasta'
          AND k.TABLE_NAME = source_table
          AND k.CONSTRAINT_NAME = 'PRIMARY';

        SET trigger_sql = CONCAT(
            'CREATE TRIGGER esirs_rshasta.`audit_ai_', source_table, '` AFTER INSERT ON esirs_rshasta.`', source_table, '` FOR EACH ROW BEGIN ',
            'IF COALESCE(@audit_enabled, 0) = 1 THEN ',
            'IF @audit_category = ''PPA'' THEN INSERT INTO esirs_rshasta_genlogs.audit_logs_ppa ',
            '(USER_ID, ACTION, CONTROLLER, METHOD_NAME, SOURCE_TABLE, RECORD_KEY, OLD_DATA, NEW_DATA, IDXPASIEN, IDXDAFTAR, IP_ADDRESS, URL, CREATED_AT) VALUES ',
            '(@audit_user_id, ''CREATE'', @audit_controller, @audit_method, ', QUOTE(source_table), ', ', new_key, ', NULL, ', new_json, ', @audit_patient, @audit_registration, @audit_ip, @audit_url, NOW()); ',
            'ELSEIF @audit_category = ''PENUNJANG'' THEN INSERT INTO esirs_rshasta_genlogs.audit_logs_penunjang ',
            '(USER_ID, ACTION, CONTROLLER, METHOD_NAME, SOURCE_TABLE, RECORD_KEY, OLD_DATA, NEW_DATA, IDXPASIEN, IDXDAFTAR, IP_ADDRESS, URL, CREATED_AT) VALUES ',
            '(@audit_user_id, ''CREATE'', @audit_controller, @audit_method, ', QUOTE(source_table), ', ', new_key, ', NULL, ', new_json, ', @audit_patient, @audit_registration, @audit_ip, @audit_url, NOW()); END IF; END IF; END'
        );
        SET @trigger_sql = trigger_sql;
        PREPARE statement FROM @trigger_sql; EXECUTE statement; DEALLOCATE PREPARE statement;

        SET trigger_sql = CONCAT(
            'CREATE TRIGGER esirs_rshasta.`audit_au_', source_table, '` AFTER UPDATE ON esirs_rshasta.`', source_table, '` FOR EACH ROW BEGIN ',
            'IF COALESCE(@audit_enabled, 0) = 1 THEN ',
            'IF @audit_category = ''PPA'' THEN INSERT INTO esirs_rshasta_genlogs.audit_logs_ppa ',
            '(USER_ID, ACTION, CONTROLLER, METHOD_NAME, SOURCE_TABLE, RECORD_KEY, OLD_DATA, NEW_DATA, IDXPASIEN, IDXDAFTAR, IP_ADDRESS, URL, CREATED_AT) VALUES ',
            '(@audit_user_id, COALESCE(@audit_action, ''UPDATE''), @audit_controller, @audit_method, ', QUOTE(source_table), ', ', new_key, ', ', old_json, ', ', new_json, ', @audit_patient, @audit_registration, @audit_ip, @audit_url, NOW()); ',
            'ELSEIF @audit_category = ''PENUNJANG'' THEN INSERT INTO esirs_rshasta_genlogs.audit_logs_penunjang ',
            '(USER_ID, ACTION, CONTROLLER, METHOD_NAME, SOURCE_TABLE, RECORD_KEY, OLD_DATA, NEW_DATA, IDXPASIEN, IDXDAFTAR, IP_ADDRESS, URL, CREATED_AT) VALUES ',
            '(@audit_user_id, COALESCE(@audit_action, ''UPDATE''), @audit_controller, @audit_method, ', QUOTE(source_table), ', ', new_key, ', ', old_json, ', ', new_json, ', @audit_patient, @audit_registration, @audit_ip, @audit_url, NOW()); END IF; END IF; END'
        );
        SET @trigger_sql = trigger_sql;
        PREPARE statement FROM @trigger_sql; EXECUTE statement; DEALLOCATE PREPARE statement;

        SET trigger_sql = CONCAT(
            'CREATE TRIGGER esirs_rshasta.`audit_ad_', source_table, '` AFTER DELETE ON esirs_rshasta.`', source_table, '` FOR EACH ROW BEGIN ',
            'IF COALESCE(@audit_enabled, 0) = 1 THEN ',
            'IF @audit_category = ''PPA'' THEN INSERT INTO esirs_rshasta_genlogs.audit_logs_ppa ',
            '(USER_ID, ACTION, CONTROLLER, METHOD_NAME, SOURCE_TABLE, RECORD_KEY, OLD_DATA, NEW_DATA, IDXPASIEN, IDXDAFTAR, IP_ADDRESS, URL, CREATED_AT) VALUES ',
            '(@audit_user_id, ''DELETE'', @audit_controller, @audit_method, ', QUOTE(source_table), ', ', old_key, ', ', old_json, ', NULL, @audit_patient, @audit_registration, @audit_ip, @audit_url, NOW()); ',
            'ELSEIF @audit_category = ''PENUNJANG'' THEN INSERT INTO esirs_rshasta_genlogs.audit_logs_penunjang ',
            '(USER_ID, ACTION, CONTROLLER, METHOD_NAME, SOURCE_TABLE, RECORD_KEY, OLD_DATA, NEW_DATA, IDXPASIEN, IDXDAFTAR, IP_ADDRESS, URL, CREATED_AT) VALUES ',
            '(@audit_user_id, ''DELETE'', @audit_controller, @audit_method, ', QUOTE(source_table), ', ', old_key, ', ', old_json, ', NULL, @audit_patient, @audit_registration, @audit_ip, @audit_url, NOW()); END IF; END IF; END'
        );
        SET @trigger_sql = trigger_sql;
        PREPARE statement FROM @trigger_sql; EXECUTE statement; DEALLOCATE PREPARE statement;
    END LOOP;
    CLOSE table_cursor;
END$$

CALL esirs_rshasta.refresh_audit_snapshot_triggers()$$

DELIMITER ;
