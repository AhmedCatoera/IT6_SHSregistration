<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::getConnection()->getDriverName() !== 'mysql') {
            return;
        }

        DB::unprepared('DROP PROCEDURE IF EXISTS sp_register_student');
        DB::unprepared('DROP PROCEDURE IF EXISTS sp_validate_registration');
        DB::unprepared('DROP PROCEDURE IF EXISTS sp_archive_registration');
        DB::unprepared('DROP PROCEDURE IF EXISTS sp_progress_student');

        DB::unprepared(<<<'SQL'
CREATE PROCEDURE sp_register_student(
  IN p_st_first_name VARCHAR(255),
  IN p_st_middle_name VARCHAR(255),
  IN p_st_last_name VARCHAR(255),
  IN p_st_suffix VARCHAR(255),
  IN p_st_birthdate DATE,
  IN p_st_gender VARCHAR(32),
  IN p_st_contact VARCHAR(64),
  IN p_st_email VARCHAR(255),
  IN p_st_address TEXT,
  IN p_lrn VARCHAR(32),
  IN p_g1_first_name VARCHAR(255),
  IN p_g1_middle_name VARCHAR(255),
  IN p_g1_last_name VARCHAR(255),
  IN p_g1_suffix VARCHAR(255),
  IN p_g1_birthdate DATE,
  IN p_g1_gender VARCHAR(32),
  IN p_g1_contact VARCHAR(64),
  IN p_g1_email VARCHAR(255),
  IN p_g1_address TEXT,
  IN p_g1_occupation VARCHAR(255),
  IN p_g1_relationship VARCHAR(64),
  IN p_g2_first_name VARCHAR(255),
  IN p_g2_middle_name VARCHAR(255),
  IN p_g2_last_name VARCHAR(255),
  IN p_g2_suffix VARCHAR(255),
  IN p_g2_birthdate DATE,
  IN p_g2_gender VARCHAR(32),
  IN p_g2_contact VARCHAR(64),
  IN p_g2_email VARCHAR(255),
  IN p_g2_address TEXT,
  IN p_g2_occupation VARCHAR(255),
  IN p_g2_relationship VARCHAR(64),
  IN p_school_year_id BIGINT UNSIGNED,
  IN p_grade TINYINT UNSIGNED,
  IN p_track VARCHAR(64),
  IN p_strand VARCHAR(64),
  IN p_student_type VARCHAR(32),
  IN p_username VARCHAR(255),
  IN p_password_hash VARCHAR(255),
  OUT p_registration_id BIGINT UNSIGNED,
  OUT p_account_id BIGINT UNSIGNED,
  OUT p_student_id BIGINT UNSIGNED
)
BEGIN
  DECLARE v_st_person BIGINT UNSIGNED;
  DECLARE v_g1_person BIGINT UNSIGNED;
  DECLARE v_g1_id BIGINT UNSIGNED;
  DECLARE v_g2_person BIGINT UNSIGNED;
  DECLARE v_g2_id BIGINT UNSIGNED;

  SET p_registration_id = NULL;
  SET p_account_id = NULL;
  SET p_student_id = NULL;

  INSERT INTO persons (first_name, middle_name, last_name, suffix, birthdate, gender, contact_number, email, address, status, created_at, updated_at)
  VALUES (p_st_first_name, p_st_middle_name, p_st_last_name, p_st_suffix, p_st_birthdate, p_st_gender, p_st_contact, p_st_email, p_st_address, 'active', NOW(), NOW());
  SET v_st_person = LAST_INSERT_ID();

  INSERT INTO students (person_id, lrn, intent_to_progress, created_at, updated_at)
  VALUES (v_st_person, p_lrn, 0, NOW(), NOW());
  SET p_student_id = LAST_INSERT_ID();

  INSERT INTO persons (first_name, middle_name, last_name, suffix, birthdate, gender, contact_number, email, address, status, created_at, updated_at)
  VALUES (p_g1_first_name, p_g1_middle_name, p_g1_last_name, p_g1_suffix, p_g1_birthdate, p_g1_gender, p_g1_contact, p_g1_email, p_g1_address, 'active', NOW(), NOW());
  SET v_g1_person = LAST_INSERT_ID();

  INSERT INTO guardians (person_id, occupation, relationship, created_at, updated_at)
  VALUES (v_g1_person, p_g1_occupation, p_g1_relationship, NOW(), NOW());
  SET v_g1_id = LAST_INSERT_ID();

  INSERT INTO student_guardian (student_id, guardian_id, created_at, updated_at)
  VALUES (p_student_id, v_g1_id, NOW(), NOW());

  IF p_g2_first_name IS NOT NULL AND CHAR_LENGTH(TRIM(p_g2_first_name)) > 0 THEN
    INSERT INTO persons (first_name, middle_name, last_name, suffix, birthdate, gender, contact_number, email, address, status, created_at, updated_at)
    VALUES (p_g2_first_name, p_g2_middle_name, p_g2_last_name, p_g2_suffix, p_g2_birthdate, p_g2_gender, p_g2_contact, p_g2_email, p_g2_address, 'active', NOW(), NOW());
    SET v_g2_person = LAST_INSERT_ID();

    INSERT INTO guardians (person_id, occupation, relationship, created_at, updated_at)
    VALUES (v_g2_person, p_g2_occupation, p_g2_relationship, NOW(), NOW());
    SET v_g2_id = LAST_INSERT_ID();

    INSERT INTO student_guardian (student_id, guardian_id, created_at, updated_at)
    VALUES (p_student_id, v_g2_id, NOW(), NOW());
  END IF;

  INSERT INTO accounts (person_id, username, password, role, status, created_at, updated_at)
  VALUES (v_st_person, p_username, p_password_hash, 'student', 'active', NOW(), NOW());
  SET p_account_id = LAST_INSERT_ID();

  INSERT INTO registrations (student_id, school_year_id, grade_level, track, strand, student_type, status, is_active, carried_from_school_year_id, created_at, updated_at)
  VALUES (p_student_id, p_school_year_id, p_grade, p_track, p_strand, p_student_type, 'pending', 1, NULL, NOW(), NOW());
  SET p_registration_id = LAST_INSERT_ID();

  INSERT INTO documents (registration_id, document_type_id, file_path, version_no, created_at, updated_at)
  SELECT p_registration_id, dt.document_type_id, '', 1, NOW(), NOW()
  FROM document_types dt WHERE dt.is_active = 1;

  INSERT INTO document_validations (document_id, validated_by, status, remarks, created_at, updated_at)
  SELECT d.document_id, NULL, 'pending', NULL, NOW(), NOW()
  FROM documents d WHERE d.registration_id = p_registration_id;
END
SQL);

        DB::unprepared(<<<'SQL'
CREATE PROCEDURE sp_validate_registration(
  IN p_registration_id BIGINT UNSIGNED,
  IN p_action VARCHAR(32),
  IN p_employee_id BIGINT UNSIGNED
)
BEGIN
  IF p_action = 'approve' THEN
    INSERT INTO document_validations (document_id, validated_by, status, remarks, created_at, updated_at)
    SELECT d.document_id, p_employee_id, 'approved', NULL, NOW(), NOW()
    FROM documents d WHERE d.registration_id = p_registration_id;
  ELSEIF p_action = 'reject' THEN
    INSERT INTO document_validations (document_id, validated_by, status, remarks, created_at, updated_at)
    SELECT d.document_id, p_employee_id, 'rejected', NULL, NOW(), NOW()
    FROM documents d WHERE d.registration_id = p_registration_id;
  ELSEIF p_action = 'for_revision' THEN
    INSERT INTO document_validations (document_id, validated_by, status, remarks, created_at, updated_at)
    SELECT d.document_id, p_employee_id, 'resubmit', NULL, NOW(), NOW()
    FROM documents d WHERE d.registration_id = p_registration_id;
  END IF;
END
SQL);

        DB::unprepared(<<<'SQL'
CREATE PROCEDURE sp_archive_registration(
  IN p_registration_id BIGINT UNSIGNED,
  IN p_archive TINYINT(1)
)
BEGIN
  IF p_archive = 1 THEN
    UPDATE registrations SET is_active = 0, updated_at = NOW() WHERE registration_id = p_registration_id;
  ELSE
    UPDATE registrations SET is_active = 1, updated_at = NOW() WHERE registration_id = p_registration_id;
  END IF;
END
SQL);

        DB::unprepared(<<<'SQL'
CREATE PROCEDURE sp_progress_student(
  IN p_registration_id BIGINT UNSIGNED,
  IN p_employee_id BIGINT UNSIGNED
)
BEGIN
  DECLARE v_student BIGINT UNSIGNED;
  DECLARE v_old_sy BIGINT UNSIGNED;
  DECLARE v_new_sy BIGINT UNSIGNED;
  DECLARE v_grade TINYINT UNSIGNED;
  DECLARE v_track VARCHAR(64);
  DECLARE v_strand VARCHAR(64);
  DECLARE v_new_reg BIGINT UNSIGNED;
  DECLARE v_status VARCHAR(32);

  SELECT student_id, school_year_id, grade_level, track, strand, status
    INTO v_student, v_old_sy, v_grade, v_track, v_strand, v_status
  FROM registrations WHERE registration_id = p_registration_id LIMIT 1;

  IF v_status <> 'approved' THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'registration_not_approved';
  END IF;

  SELECT sy.school_year_id INTO v_new_sy
  FROM school_years sy
  WHERE sy.year_start = (SELECT year_end FROM school_years WHERE school_year_id = v_old_sy LIMIT 1)
  LIMIT 1;

  IF v_new_sy IS NULL THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'next_school_year_not_found';
  END IF;

  IF v_grade >= 12 THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'already_grade_12';
  END IF;

  UPDATE registrations SET is_active = 0, updated_at = NOW() WHERE registration_id = p_registration_id;

  INSERT INTO registrations (student_id, school_year_id, grade_level, track, strand, student_type, status, is_active, carried_from_school_year_id, created_at, updated_at)
  VALUES (v_student, v_new_sy, v_grade + 1, v_track, v_strand, 'returning', 'pending', 1, v_old_sy, NOW(), NOW());
  SET v_new_reg = LAST_INSERT_ID();

  INSERT INTO documents (registration_id, document_type_id, file_path, version_no, created_at, updated_at)
  SELECT v_new_reg, d.document_type_id, d.file_path, d.version_no, NOW(), NOW()
  FROM documents d WHERE d.registration_id = p_registration_id;

  INSERT INTO document_validations (document_id, validated_by, status, remarks, created_at, updated_at)
  SELECT d.document_id, NULL, 'pending', NULL, NOW(), NOW()
  FROM documents d WHERE d.registration_id = v_new_reg;

  UPDATE students SET intent_to_progress = 0, updated_at = NOW() WHERE student_id = v_student;
END
SQL);
    }

    public function down(): void
    {
        if (Schema::getConnection()->getDriverName() !== 'mysql') {
            return;
        }

        DB::unprepared('DROP PROCEDURE IF EXISTS sp_progress_student');
        DB::unprepared('DROP PROCEDURE IF EXISTS sp_archive_registration');
        DB::unprepared('DROP PROCEDURE IF EXISTS sp_validate_registration');
        DB::unprepared('DROP PROCEDURE IF EXISTS sp_register_student');
    }
};
