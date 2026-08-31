<?php
namespace App\Repositories;
use PDO;
use App\Core\Database;
class ReportRepository {
 private $db;
 public function __construct(){ $this->db=Database::getPDO(); }
 public function getFacultySummary(int $ayId): array {
  $sql="SELECT f.id, f.full_name, f.employee_id, d.department_name, lt.leave_code, lt.leave_name, COALESCE(SUM(l.number_of_days),0) as taken, sl.sanctioned_days, (sl.sanctioned_days - COALESCE(SUM(l.number_of_days),0)) as remaining FROM faculty f CROSS JOIN sanctioned_leaves sl JOIN leave_types lt ON sl.leave_type_id=lt.id JOIN departments d ON f.department_id=d.id LEFT JOIN leaves l ON l.faculty_id=f.id AND l.leave_type_id=sl.leave_type_id AND l.academic_year_id=sl.academic_year_id AND l.is_deleted=0 WHERE sl.academic_year_id=:ay_id AND f.is_active=1 GROUP BY f.id, d.department_name, lt.id, sl.sanctioned_days ORDER BY d.department_name, f.full_name, lt.leave_code";
  $stmt=$this->db->prepare($sql); $stmt->execute([':ay_id'=>$ayId]); return $stmt->fetchAll();
 }
 public function getFacultySummaryGrouped(int $ayId): array {
  $sql="SELECT f.id, f.full_name, f.employee_id, d.department_name, COALESCE(SUM(l.number_of_days),0) as total_taken FROM faculty f LEFT JOIN leaves l ON f.id=l.faculty_id AND l.academic_year_id=:ay_id LEFT JOIN departments d ON f.department_id=d.id WHERE f.is_active=1 GROUP BY f.id ORDER BY d.department_name, f.full_name";
  $stmt=$this->db->prepare($sql); $stmt->execute([':ay_id'=>$ayId]); return $stmt->fetchAll();
 }
 public function getLeaveBalance(int $ayId): array {
  $sql="SELECT f.id, f.full_name, f.employee_id, lt.leave_code, lt.leave_name, sl.sanctioned_days, COALESCE(SUM(l.number_of_days),0) as taken, (sl.sanctioned_days - COALESCE(SUM(l.number_of_days),0)) as remaining FROM sanctioned_leaves sl JOIN leave_types lt ON sl.leave_type_id=lt.id CROSS JOIN faculty f LEFT JOIN leaves l ON l.faculty_id=f.id AND l.leave_type_id=sl.leave_type_id AND l.academic_year_id=sl.academic_year_id AND l.is_deleted=0 WHERE sl.academic_year_id=:ay_id AND f.is_active=1 GROUP BY f.id, lt.id ORDER BY f.full_name, lt.leave_code";
  $stmt=$this->db->prepare($sql); $stmt->execute([':ay_id'=>$ayId]); return $stmt->fetchAll();
 }
 public function getLeaveRegister(int $ayId): array {
  $sql="SELECT l.*, f.full_name, f.employee_id, d.department_name, ay.year_name, lt.leave_code, lt.leave_name, u.full_name as entered_by_name FROM leaves l JOIN faculty f ON l.faculty_id=f.id JOIN departments d ON f.department_id=d.id JOIN academic_years ay ON l.academic_year_id=ay.id JOIN leave_types lt ON l.leave_type_id=lt.id JOIN users u ON l.entered_by=u.id WHERE l.academic_year_id=:ay_id AND l.is_deleted=0 ORDER BY l.from_date DESC";
  $stmt=$this->db->prepare($sql); $stmt->execute([':ay_id'=>$ayId]); return $stmt->fetchAll();
 }
 public function getFacultyDetail(int $facultyId, int $ayId): array {
  $stmt=$this->db->prepare("SELECT l.*, ay.year_name, lt.leave_code, lt.leave_name, u.full_name as entered_by_name FROM leaves l JOIN academic_years ay ON l.academic_year_id=ay.id JOIN leave_types lt ON l.leave_type_id=lt.id JOIN users u ON l.entered_by=u.id WHERE l.faculty_id=:fid AND l.academic_year_id=:aid ORDER BY l.from_date DESC");
  $stmt->execute([':fid'=>$facultyId,':aid'=>$ayId]); return $stmt->fetchAll();
 }
 public function getMySummary(int $facultyId): array {
  $sql="SELECT lt.leave_code, lt.leave_name, sl.sanctioned_days, COALESCE(SUM(l.number_of_days),0) as taken, (sl.sanctioned_days - COALESCE(SUM(l.number_of_days),0)) as remaining FROM sanctioned_leaves sl JOIN leave_types lt ON sl.leave_type_id=lt.id LEFT JOIN leaves l ON l.faculty_id=:fid AND l.leave_type_id=sl.leave_type_id AND l.academic_year_id=sl.academic_year_id WHERE sl.academic_year_id=(SELECT id FROM academic_years WHERE is_current=1 AND is_active=1 LIMIT 1) AND sl.applicable_to='ALL_FACULTY' GROUP BY lt.id, sl.sanctioned_days, lt.leave_code, lt.leave_name";
  $stmt=$this->db->prepare($sql); $stmt->execute([':fid'=>$facultyId]); return $stmt->fetchAll();
 }
 public function getMyLeaves(int $facultyId): array {
  $stmt=$this->db->prepare("SELECT l.*, ay.year_name, lt.leave_code, lt.leave_name FROM leaves l JOIN academic_years ay ON l.academic_year_id=ay.id JOIN leave_types lt ON l.leave_type_id=lt.id WHERE l.faculty_id=:fid ORDER BY l.from_date DESC");
  $stmt->execute([':fid'=>$facultyId]); return $stmt->fetchAll();
 }
}
