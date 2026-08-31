<?php
namespace App\Repositories;
use PDO;
use App\Models\Model;
class LeaveRepository extends Model {
 protected string $table='leaves';
 public function getForDatatable(array $params): array {
  $draw=(int)($params['draw']??1); $start=(int)($params['start']??0); $len=(int)($params['length']??10); $search=$params['search']['value']??''; $col=$params['order'][0]['column']??0; $dir=$params['order'][0]['dir']??'asc';
  $cols=['id','faculty_name','employee_id','year_name','leave_code','from_date','to_date','number_of_days','entered_by_name','created_at'];
  $base="SELECT l.*, f.full_name as faculty_name, f.employee_id, ay.year_name, lt.leave_code, u.full_name as entered_by_name FROM leaves l JOIN faculty f ON l.faculty_id=f.id JOIN academic_years ay ON l.academic_year_id=ay.id JOIN leave_types lt ON l.leave_type_id=lt.id JOIN users u ON l.entered_by=u.id WHERE l.is_deleted=0";
  $where=''; $p2=[]; if($search){ $where=" AND (f.full_name LIKE :s1 OR f.employee_id LIKE :s2 OR lt.leave_code LIKE :s3)"; $p2[':s1']='%'.$search.'%'; $p2[':s2']='%'.$search.'%'; $p2[':s3']='%'.$search.'%'; }
  if(!empty($params['faculty_id'])){ $where.=" AND l.faculty_id=:fid"; $p2[':fid']=$params['faculty_id']; }
  if(!empty($params['academic_year_id'])){ $where.=" AND l.academic_year_id=:ay"; $p2[':ay']=$params['academic_year_id']; }
  $total=$this->db->query("SELECT COUNT(*) FROM leaves l JOIN faculty f ON l.faculty_id=f.id JOIN academic_years ay ON l.academic_year_id=ay.id JOIN leave_types lt ON l.leave_type_id=lt.id JOIN users u ON l.entered_by=u.id WHERE l.is_deleted=0")->fetchColumn(); $recordsTotal=(int)$total;
  $fst=$this->db->prepare("SELECT COUNT(*) FROM leaves l JOIN faculty f ON l.faculty_id=f.id JOIN academic_years ay ON l.academic_year_id=ay.id JOIN leave_types lt ON l.leave_type_id=lt.id JOIN users u ON l.entered_by=u.id WHERE l.is_deleted=0 $where"); foreach($p2 as $k=>$v) $fst->bindValue($k,$v); $fst->execute(); $recordsFiltered=(int)$fst->fetchColumn();
  $order=$cols[$col]??'id'; $orderDir=strtoupper($dir)==='DESC'?'DESC':'ASC';
  $sql="$base $where ORDER BY $order $orderDir LIMIT :st, :ln"; $stmt=$this->db->prepare($sql); foreach($p2 as $k=>$v) $stmt->bindValue($k,$v); $stmt->bindValue(':st',$start,PDO::PARAM_INT); $stmt->bindValue(':ln',$len,PDO::PARAM_INT); $stmt->execute(); $data=$stmt->fetchAll();
  foreach($data as &$r){ $id=(int)$r['id']; $csrf=csrf_token(); $r['action']='<a href="'.APP_URL.'leaves/'.$id.'" class="btn btn-sm btn-info">View</a> <a href="'.APP_URL.'leaves/'.$id.'/edit" class="btn btn-sm btn-warning">Edit</a> <form method="POST" style="display:inline" action="'.APP_URL.'leaves/'.$id.'/deactivate" onsubmit="return confirm(\'Delete?\')"><input type="hidden" name="csrf_token" value="'.$csrf.'"><button class="btn btn-sm btn-danger">Delete</button></form>'; }
  return ['draw'=>$draw,'recordsTotal'=>$recordsTotal,'recordsFiltered'=>$recordsFiltered,'data'=>$data];
 }
 public function create(array $data): int { $stmt=$this->db->prepare("INSERT INTO leaves (faculty_id, academic_year_id, leave_type_id, from_date, to_date, number_of_days, remarks, entered_by) VALUES (:fid,:ay,:lt,:fd,:td,:days,:rem,:ent)"); $stmt->execute([':fid'=>$data['faculty_id'],':ay'=>$data['academic_year_id'],':lt'=>$data['leave_type_id'],':fd'=>$data['from_date'],':td'=>$data['to_date'],':days'=>$data['number_of_days'],':rem'=>$data['remarks']??null,':ent'=>$data['entered_by']]); return (int)$this->db->lastInsertId(); }
 public function update(int $id, array $data): bool { $stmt=$this->db->prepare("UPDATE leaves SET faculty_id=:fid, academic_year_id=:ay, leave_type_id=:lt, from_date=:fd, to_date=:td, number_of_days=:days, remarks=:rem WHERE id=:id"); return $stmt->execute([':fid'=>$data['faculty_id'],':ay'=>$data['academic_year_id'],':lt'=>$data['leave_type_id'],':fd'=>$data['from_date'],':td'=>$data['to_date'],':days'=>$data['number_of_days'],':rem'=>$data['remarks']??null,':id'=>$id]); }
 public function findByFaculty(int $fid): array { $stmt=$this->db->prepare("SELECT l.*, ay.year_name, lt.leave_code, lt.leave_name FROM leaves l JOIN academic_years ay ON l.academic_year_id=ay.id JOIN leave_types lt ON l.leave_type_id=lt.id WHERE l.faculty_id=:fid AND l.is_deleted=0 ORDER BY l.from_date DESC"); $stmt->execute([':fid'=>$fid]); return $stmt->fetchAll(); }
 public function hasOverlap(int $fid, string $fd, string $td, ?int $ex=null): bool { $sql="SELECT COUNT(*) FROM leaves WHERE faculty_id=:fid AND from_date <= :td AND to_date >= :fd AND is_deleted=0"; $p=[':fid'=>$fid,':fd'=>$fd,':td'=>$td]; if($ex){ $sql.=" AND id != :ex"; $p[':ex']=$ex; } $stmt=$this->db->prepare($sql); $stmt->execute($p); return (int)$stmt->fetchColumn()>0; }
 public function getTakenDays(int $fid, int $ay, int $lt): int { $stmt=$this->db->prepare("SELECT COALESCE(SUM(number_of_days),0) FROM leaves WHERE faculty_id=:fid AND academic_year_id=:ay AND leave_type_id=:lt AND is_deleted=0"); $stmt->execute([':fid'=>$fid,':ay'=>$ay,':lt'=>$lt]); return (int)$stmt->fetchColumn(); }
}
