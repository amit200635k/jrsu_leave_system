<?php
namespace App\Repositories;
use PDO;
use App\Models\Model;
use App\Core\Database;
class FacultyRepository extends Model {
 protected string $table='faculty';
 public function getAll(): array { $stmt=$this->db->query("SELECT f.*, d.department_name FROM {$this->table} f LEFT JOIN departments d ON f.department_id=d.id WHERE f.is_active=1 ORDER BY f.full_name"); return $stmt->fetchAll(); }
 public function getForDatatable(array $params): array {
  $draw=(int)($params['draw']??1); $start=(int)($params['start']??0); $len=(int)($params['length']??10); $search=$params['search']['value']??''; $col=$params['order'][0]['column']??0; $dir=$params['order'][0]['dir']??'asc';
  $cols=['id','employee_id','full_name','designation','department_name','is_active','created_at'];
  $total=$this->db->query("SELECT COUNT(*) FROM {$this->table} f LEFT JOIN departments d ON f.department_id=d.id")->fetchColumn(); $recordsTotal=(int)$total;
  $where="WHERE f.is_active=1"; $p2=[]; if($search){ $where.=" AND (f.employee_id LIKE :s1 OR f.full_name LIKE :s2 OR d.department_name LIKE :s3)"; $p2[':s1']='%'.$search.'%'; $p2[':s2']='%'.$search.'%'; $p2[':s3']='%'.$search.'%'; }
  $fst=$this->db->prepare("SELECT COUNT(*) FROM {$this->table} f LEFT JOIN departments d ON f.department_id=d.id $where"); foreach($p2 as $k=>$v) $fst->bindValue($k,$v); $fst->execute(); $recordsFiltered=(int)$fst->fetchColumn();
  $order=$cols[$col]??'id'; $orderDir=strtoupper($dir)==='DESC'?'DESC':'ASC';
  $sql="SELECT f.*, d.department_name FROM {$this->table} f LEFT JOIN departments d ON f.department_id=d.id $where ORDER BY $order $orderDir LIMIT :st, :ln"; $stmt=$this->db->prepare($sql); foreach($p2 as $k=>$v) $stmt->bindValue($k,$v); $stmt->bindValue(':st',$start,PDO::PARAM_INT); $stmt->bindValue(':ln',$len,PDO::PARAM_INT); $stmt->execute(); $data=$stmt->fetchAll();
  foreach($data as &$row){ $id=(int)$row['id']; $csrf=csrf_token(); $row['is_active']=$row['is_active']?'<span class="badge bg-success">Active</span>':'<span class="badge bg-danger">Inactive</span>'; $row['action']='<a href="'.APP_URL.'faculty/'.$id.'/edit" class="btn btn-sm btn-info">Edit</a> <form method="POST" style="display:inline" action="'.APP_URL.'faculty/'.$id.'/deactivate" onsubmit="return confirm(\'Deactivate?\')"><input type="hidden" name="csrf_token" value="'.$csrf.'"><button class="btn btn-sm btn-danger">Deactivate</button></form>'; }
  return ['draw'=>$draw,'recordsTotal'=>$recordsTotal,'recordsFiltered'=>$recordsFiltered,'data'=>$data];
 }
 public function create(array $data): int { $stmt=$this->db->prepare("INSERT INTO {$this->table} (employee_id, full_name, designation, department_id, date_of_joining, date_of_birth) VALUES (:emp,:name,:desig,:dept,:doj,:dob)"); $stmt->execute([':emp'=>$data['employee_id'],':name'=>$data['full_name'],':desig'=>$data['designation']??null,':dept'=>$data['department_id']??null,':doj'=>$data['date_of_joining']??null,':dob'=>$data['date_of_birth']??null]); return (int)$this->db->lastInsertId(); }
 public function update(int $id, array $data): bool { $stmt=$this->db->prepare("UPDATE {$this->table} SET employee_id=:emp, full_name=:name, designation=:desig, department_id=:dept, date_of_joining=:doj, date_of_birth=:dob WHERE id=:id"); return $stmt->execute([':emp'=>$data['employee_id'],':name'=>$data['full_name'],':desig'=>$data['designation']??null,':dept'=>$data['department_id']??null,':doj'=>$data['date_of_joining']??null,':dob'=>$data['date_of_birth']??null,':id'=>$id]); }
 public function deactivate(int $id): bool { $stmt=$this->db->prepare("UPDATE {$this->table} SET is_active=0 WHERE id=:id"); return $stmt->execute([':id'=>$id]); }
 public function findByEmpId(string $emp): ?array { $stmt=$this->db->prepare("SELECT * FROM {$this->table} WHERE employee_id=:emp LIMIT 1"); $stmt->execute([':emp'=>$emp]); return $stmt->fetch()?:null; }
 public function getActiveForDept(?int $dept=null): array { $sql="SELECT * FROM {$this->table} WHERE is_active=1"; $p=[]; if($dept){ $sql.=" AND department_id=:dept"; $p[':dept']=$dept; } $sql.=" ORDER BY full_name"; $stmt=$this->db->prepare($sql); $stmt->execute($p); return $stmt->fetchAll(); }
 public function getFacultyWithDept(): array { return $this->getAll(); }
 public function getDashboardStats(): array { $stmt=$this->db->query("SELECT COUNT(*) as total FROM {$this->table} WHERE is_active=1"); $total=(int)$stmt->fetch()['total']; return ['total'=>$total]; }
}
