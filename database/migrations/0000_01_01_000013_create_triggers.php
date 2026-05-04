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

        DB::unprepared('DROP TRIGGER IF EXISTS trg_after_document_validation_insert');
        DB::unprepared('DROP TRIGGER IF EXISTS trg_after_document_validation_update');
        DB::unprepared('DROP TRIGGER IF EXISTS trg_prevent_duplicate_active_registration');
        DB::unprepared('DROP TRIGGER IF EXISTS trg_prevent_duplicate_active_registration_upd');
        DB::unprepared('DROP TRIGGER IF EXISTS trg_notify_on_progression_confirmed');
        DB::unprepared('DROP TRIGGER IF EXISTS trg_ensure_active_admin_upd');
        DB::unprepared('DROP TRIGGER IF EXISTS trg_ensure_active_admin_del');

        DB::unprepared(<<<'SQL'
CREATE TRIGGER trg_after_document_validation_insert
AFTER INSERT ON document_validations
FOR EACH ROW
BEGIN
  DECLARE v_reg BIGINT UNSIGNED DEFAULT NULL;
  DECLARE v_new_status VARCHAR(32) DEFAULT 'pending';

  SELECT d.registration_id INTO v_reg FROM documents d WHERE d.document_id = NEW.document_id LIMIT 1;

  SELECT (
    CASE
      WHEN SUM(CASE WHEN z.status = 'rejected' THEN 1 ELSE 0 END) > 0 THEN 'rejected'
      WHEN SUM(CASE WHEN z.status = 'resubmit' THEN 1 ELSE 0 END) > 0 THEN 'for_revision'
      WHEN SUM(CASE WHEN z.status = 'pending' THEN 1 ELSE 0 END) > 0 THEN 'pending'
      WHEN COUNT(*) > 0 AND SUM(CASE WHEN z.status = 'approved' THEN 1 ELSE 0 END) = COUNT(*) THEN 'approved'
      ELSE 'pending'
    END
  ) INTO v_new_status
  FROM (
    SELECT dv.status AS status
    FROM document_validations dv
    INNER JOIN (
      SELECT document_id, MAX(validation_id) AS mx FROM document_validations GROUP BY document_id
    ) lm ON lm.document_id = dv.document_id AND dv.validation_id = lm.mx
    INNER JOIN documents doc ON doc.document_id = dv.document_id
    WHERE doc.registration_id = v_reg
  ) z;

  IF v_reg IS NOT NULL THEN
    UPDATE registrations SET status = COALESCE(v_new_status, 'pending'), updated_at = NOW() WHERE registration_id = v_reg;
  END IF;

  IF NEW.status = 'resubmit' THEN
    INSERT INTO notifications (account_id, message, type, is_read, created_at)
    SELECT a.account_id,
           CONCAT('A registrar flagged a document for resubmission.'),
           'document_resubmit',
           0,
           NOW()
    FROM documents d
    INNER JOIN registrations r ON r.registration_id = d.registration_id
    INNER JOIN students s ON s.student_id = r.student_id
    INNER JOIN accounts a ON a.person_id = s.person_id AND a.role = 'student'
    WHERE d.document_id = NEW.document_id
    LIMIT 1;
  END IF;
END
SQL);

        DB::unprepared(<<<'SQL'
CREATE TRIGGER trg_after_document_validation_update
AFTER UPDATE ON document_validations
FOR EACH ROW
BEGIN
  DECLARE v_reg BIGINT UNSIGNED DEFAULT NULL;
  DECLARE v_new_status VARCHAR(32) DEFAULT 'pending';

  SELECT d.registration_id INTO v_reg FROM documents d WHERE d.document_id = NEW.document_id LIMIT 1;

  SELECT (
    CASE
      WHEN SUM(CASE WHEN z.status = 'rejected' THEN 1 ELSE 0 END) > 0 THEN 'rejected'
      WHEN SUM(CASE WHEN z.status = 'resubmit' THEN 1 ELSE 0 END) > 0 THEN 'for_revision'
      WHEN SUM(CASE WHEN z.status = 'pending' THEN 1 ELSE 0 END) > 0 THEN 'pending'
      WHEN COUNT(*) > 0 AND SUM(CASE WHEN z.status = 'approved' THEN 1 ELSE 0 END) = COUNT(*) THEN 'approved'
      ELSE 'pending'
    END
  ) INTO v_new_status
  FROM (
    SELECT dv.status AS status
    FROM document_validations dv
    INNER JOIN (
      SELECT document_id, MAX(validation_id) AS mx FROM document_validations GROUP BY document_id
    ) lm ON lm.document_id = dv.document_id AND dv.validation_id = lm.mx
    INNER JOIN documents doc ON doc.document_id = dv.document_id
    WHERE doc.registration_id = v_reg
  ) z;

  IF v_reg IS NOT NULL THEN
    UPDATE registrations SET status = COALESCE(v_new_status, 'pending'), updated_at = NOW() WHERE registration_id = v_reg;
  END IF;
END
SQL);

        DB::unprepared(<<<'SQL'
CREATE TRIGGER trg_prevent_duplicate_active_registration
BEFORE INSERT ON registrations
FOR EACH ROW
BEGIN
  IF EXISTS (
    SELECT 1 FROM registrations r
    WHERE r.student_id = NEW.student_id
      AND r.is_active = 1
      AND r.status IN ('pending','for_revision')
  ) THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'duplicate_active_registration';
  END IF;
END
SQL);

        DB::unprepared(<<<'SQL'
CREATE TRIGGER trg_prevent_duplicate_active_registration_upd
BEFORE UPDATE ON registrations
FOR EACH ROW
BEGIN
  IF NEW.is_active = 1 AND NEW.status IN ('pending','for_revision') THEN
    IF EXISTS (
      SELECT 1 FROM registrations r
      WHERE r.student_id = NEW.student_id
        AND r.is_active = 1
        AND r.status IN ('pending','for_revision')
        AND r.registration_id <> NEW.registration_id
    ) THEN
      SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'duplicate_active_registration';
    END IF;
  END IF;
END
SQL);

        DB::unprepared(<<<'SQL'
CREATE TRIGGER trg_notify_on_progression_confirmed
AFTER INSERT ON registrations
FOR EACH ROW
BEGIN
  IF NEW.carried_from_school_year_id IS NOT NULL THEN
    INSERT INTO notifications (account_id, message, type, is_read, created_at)
    SELECT a.account_id,
           CONCAT('Your progression to the next school year has been confirmed.'),
           'progression_confirmed',
           0,
           NOW()
    FROM registrations r
    INNER JOIN students s ON s.student_id = r.student_id
    INNER JOIN accounts a ON a.person_id = s.person_id AND a.role = 'student'
    WHERE r.registration_id = NEW.registration_id
    LIMIT 1;
  END IF;
END
SQL);

        DB::unprepared(<<<'SQL'
CREATE TRIGGER trg_ensure_active_admin_upd
BEFORE UPDATE ON accounts
FOR EACH ROW
BEGIN
  IF OLD.role = 'admin' AND OLD.status = 'active'
     AND (NEW.role <> 'admin' OR NEW.status <> 'active') THEN
    IF (SELECT COUNT(*) FROM accounts WHERE role = 'admin' AND status = 'active') = 1 THEN
      SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'cannot_remove_last_admin';
    END IF;
  END IF;
END
SQL);

        DB::unprepared(<<<'SQL'
CREATE TRIGGER trg_ensure_active_admin_del
BEFORE DELETE ON accounts
FOR EACH ROW
BEGIN
  IF OLD.role = 'admin' AND OLD.status = 'active' THEN
    IF (SELECT COUNT(*) FROM accounts WHERE role = 'admin' AND status = 'active') <= 1 THEN
      SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'cannot_remove_last_admin';
    END IF;
  END IF;
END
SQL);
    }

    public function down(): void
    {
        if (Schema::getConnection()->getDriverName() !== 'mysql') {
            return;
        }

        DB::unprepared('DROP TRIGGER IF EXISTS trg_ensure_active_admin_del');
        DB::unprepared('DROP TRIGGER IF EXISTS trg_ensure_active_admin_upd');
        DB::unprepared('DROP TRIGGER IF EXISTS trg_notify_on_progression_confirmed');
        DB::unprepared('DROP TRIGGER IF EXISTS trg_prevent_duplicate_active_registration_upd');
        DB::unprepared('DROP TRIGGER IF EXISTS trg_prevent_duplicate_active_registration');
        DB::unprepared('DROP TRIGGER IF EXISTS trg_after_document_validation_update');
        DB::unprepared('DROP TRIGGER IF EXISTS trg_after_document_validation_insert');
    }
};
