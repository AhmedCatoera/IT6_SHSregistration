<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $driver = Schema::getConnection()->getDriverName();

        DB::unprepared('DROP VIEW IF EXISTS vw_active_document_types');
        DB::unprepared('DROP VIEW IF EXISTS vw_student_dashboard');
        DB::unprepared('DROP VIEW IF EXISTS vw_registration_report');
        DB::unprepared('DROP VIEW IF EXISTS vw_document_status_per_registration');
        DB::unprepared('DROP VIEW IF EXISTS vw_registration_summary');

        if ($driver === 'mysql') {
            DB::unprepared(<<<'SQL'
CREATE VIEW vw_registration_summary AS
SELECT
  r.registration_id,
  r.student_id,
  r.school_year_id,
  sy.year_start AS sy_year_start,
  sy.year_end AS sy_year_end,
  r.grade_level,
  r.track,
  r.strand,
  r.student_type,
  r.status,
  r.is_active,
  r.carried_from_school_year_id,
  s.lrn,
  TRIM(CONCAT_WS(' ', p.first_name, NULLIF(p.middle_name, ''), p.last_name, NULLIF(p.suffix, ''))) AS student_name,
  p.contact_number,
  p.email
FROM registrations r
INNER JOIN students s ON s.student_id = r.student_id
INNER JOIN persons p ON p.person_id = s.person_id
INNER JOIN school_years sy ON sy.school_year_id = r.school_year_id
SQL);

            DB::unprepared(<<<'SQL'
CREATE VIEW vw_document_status_per_registration AS
SELECT
  d.document_id,
  d.registration_id,
  d.document_type_id,
  dt.name AS document_type_name,
  d.file_path,
  d.version_no,
  dv.validation_id,
  dv.status AS validation_status,
  dv.remarks,
  dv.validated_by,
  dv.updated_at AS validated_at
FROM documents d
INNER JOIN document_types dt ON dt.document_type_id = d.document_type_id
LEFT JOIN document_validations dv ON dv.document_id = d.document_id
  AND dv.validation_id = (
    SELECT MAX(dv2.validation_id) FROM document_validations dv2 WHERE dv2.document_id = d.document_id
  )
SQL);

            DB::unprepared(<<<'SQL'
CREATE VIEW vw_registration_report AS
SELECT
  r.school_year_id,
  sy.year_start,
  sy.year_end,
  r.grade_level,
  r.track,
  r.strand,
  r.status,
  COUNT(*) AS total
FROM registrations r
INNER JOIN school_years sy ON sy.school_year_id = r.school_year_id
WHERE r.is_active = 1
GROUP BY r.school_year_id, sy.year_start, sy.year_end, r.grade_level, r.track, r.strand, r.status
SQL);

            DB::unprepared(<<<'SQL'
CREATE VIEW vw_student_dashboard AS
SELECT
  r.registration_id,
  r.student_id,
  r.school_year_id,
  r.grade_level,
  r.track,
  r.strand,
  r.student_type,
  r.status,
  r.is_active,
  r.carried_from_school_year_id,
  prev.year_start AS carried_from_year_start,
  prev.year_end AS carried_from_year_end,
  sy.year_start AS sy_year_start,
  sy.year_end AS sy_year_end
FROM registrations r
INNER JOIN school_years sy ON sy.school_year_id = r.school_year_id
LEFT JOIN school_years prev ON prev.school_year_id = r.carried_from_school_year_id
WHERE r.is_active = 1
SQL);

            DB::unprepared(<<<'SQL'
CREATE VIEW vw_active_document_types AS
SELECT * FROM document_types WHERE is_active = 1
SQL);

            return;
        }

        if ($driver === 'sqlite') {
            DB::unprepared(<<<'SQL'
CREATE VIEW vw_registration_summary AS
SELECT
  r.registration_id,
  r.student_id,
  r.school_year_id,
  sy.year_start AS sy_year_start,
  sy.year_end AS sy_year_end,
  r.grade_level,
  r.track,
  r.strand,
  r.student_type,
  r.status,
  r.is_active,
  r.carried_from_school_year_id,
  s.lrn,
  TRIM(
    COALESCE(p.first_name, '') || ' ' ||
    CASE WHEN p.middle_name IS NOT NULL AND TRIM(COALESCE(p.middle_name, '')) != '' THEN TRIM(p.middle_name) || ' ' ELSE '' END ||
    COALESCE(p.last_name, '') ||
    CASE WHEN p.suffix IS NOT NULL AND TRIM(COALESCE(p.suffix, '')) != '' THEN ' ' || TRIM(p.suffix) ELSE '' END
  ) AS student_name,
  p.contact_number,
  p.email
FROM registrations r
INNER JOIN students s ON s.student_id = r.student_id
INNER JOIN persons p ON p.person_id = s.person_id
INNER JOIN school_years sy ON sy.school_year_id = r.school_year_id
SQL);

            DB::unprepared(<<<'SQL'
CREATE VIEW vw_document_status_per_registration AS
SELECT
  d.document_id,
  d.registration_id,
  d.document_type_id,
  dt.name AS document_type_name,
  d.file_path,
  d.version_no,
  dv.validation_id,
  dv.status AS validation_status,
  dv.remarks,
  dv.validated_by,
  dv.updated_at AS validated_at
FROM documents d
INNER JOIN document_types dt ON dt.document_type_id = d.document_type_id
LEFT JOIN document_validations dv ON dv.document_id = d.document_id
  AND dv.validation_id = (
    SELECT MAX(dv2.validation_id) FROM document_validations dv2 WHERE dv2.document_id = d.document_id
  )
SQL);

            DB::unprepared(<<<'SQL'
CREATE VIEW vw_registration_report AS
SELECT
  r.school_year_id,
  sy.year_start,
  sy.year_end,
  r.grade_level,
  r.track,
  r.strand,
  r.status,
  COUNT(*) AS total
FROM registrations r
INNER JOIN school_years sy ON sy.school_year_id = r.school_year_id
WHERE r.is_active = 1
GROUP BY r.school_year_id, sy.year_start, sy.year_end, r.grade_level, r.track, r.strand, r.status
SQL);

            DB::unprepared(<<<'SQL'
CREATE VIEW vw_student_dashboard AS
SELECT
  r.registration_id,
  r.student_id,
  r.school_year_id,
  r.grade_level,
  r.track,
  r.strand,
  r.student_type,
  r.status,
  r.is_active,
  r.carried_from_school_year_id,
  prev.year_start AS carried_from_year_start,
  prev.year_end AS carried_from_year_end,
  sy.year_start AS sy_year_start,
  sy.year_end AS sy_year_end
FROM registrations r
INNER JOIN school_years sy ON sy.school_year_id = r.school_year_id
LEFT JOIN school_years prev ON prev.school_year_id = r.carried_from_school_year_id
WHERE r.is_active = 1
SQL);

            DB::unprepared(<<<'SQL'
CREATE VIEW vw_active_document_types AS
SELECT * FROM document_types WHERE is_active = 1
SQL);
        }
    }

    public function down(): void
    {
        DB::unprepared('DROP VIEW IF EXISTS vw_active_document_types');
        DB::unprepared('DROP VIEW IF EXISTS vw_student_dashboard');
        DB::unprepared('DROP VIEW IF EXISTS vw_registration_report');
        DB::unprepared('DROP VIEW IF EXISTS vw_document_status_per_registration');
        DB::unprepared('DROP VIEW IF EXISTS vw_registration_summary');
    }
};
