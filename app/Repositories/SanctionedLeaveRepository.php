<?php
namespace App\Repositories;
use PDO;
use App\Models\Model;
class SanctionedLeaveRepository extends Model {
 protected string $table='sanctioned_leaves';
 public function getForDatatable(array $params): array {
  $draw=(int)($params['draw']??1); $start=(int)($params['start']??0); $len=(int)($params['length']??10); $search=$params['search']['value']??''; $col=$params['order'][0]['column']??0; $dir=$params['order'][0]['dir']??'asc';
  $cols=['id','year_name','leave_code','sanctioned_days','applicable_to','created_at'];
  $sql="SELECT sl.*, ay.year_name, lt.leave_code, lt.leave_name FROM {$this->table} sl JOIN academic_years ay ON sl.academic_year_id=ay.id JOIN leave_types lt ON sl.leave_type_id=lt.id WHERE ay.is_active=1";
  $where=''; $p2=[]; if($search){ $where=" AND (ay.year_name LIKE :s1 OR lt.leave_code LIKE :s2)"; $p2[':s1']='%'.$search.'%'; $p2[':s2']='%'.$search.'%'; }
  $total=$this->db->query("SELECT COUNT(*) FROM {$this->table} sl JOIN academic_years ay ON sl.academic_year_id=ay.id WHERE ay.is_active=1")->fetchColumn(); $recordsTotal=(int)$total;
  $fst=$this->db->prepare("SELECT COUNT(*) FROM {$this->table} sl JOIN academic_years ay ON sl.academic_year_id=ay.id JOIN leave_types lt ON sl.leave_type_id=lt.id WHERE ay.is_active=1 $where"); foreach($p2 as $k=>$v) $fst->bindValue($k,$v); $fst->execute(); $recordsFiltered=(int)$fst->fetchColumn();
  $order=$cols[$col]??'id'; $orderDir=strtoupper($dir)==='DESC'?'DESC':'ASC';
  $fullSql="$sql $where ORDER BY $order $orderDir LIMIT :st, :ln"; $stmt=$this->db->prepare($fullSql); foreach($p2 as $k=>$v) $stmt->bindValue($k,$v); $stmt->bindValue(':st',$start,PDO::PARAM_INT); $stmt->bindValue(':ln',$len,PDO::PARAM_INT); $stmt->execute(); $data=$stmt->fetchAll();
  foreach($data as &$row){
    $id=(int)$row['id']; $csrf=csrf_token();
    $row['action']='<a href="'.APP_URL.'sanctioned-leaves/'.$id.'/edit" class="btn btn-sm btn-info">Edit</a>';
  }
  return ['draw'=>$draw,'recordsTotal'=>$recordsTotal,'recordsFiltered'=>$recordsFiltered,'data'=>$data];
 }
 public function getAll(): array { $stmt=$this->db->query("SELECT sl.*, ay.year_name, lt.leave_code, lt.leave_name FROM {$this->table} sl JOIN academic_years ay ON sl.academic_year_id=ay.id JOIN leave_types lt ON sl.leave_type_id=lt.id WHERE ay.is_active=1 ORDER BY ay.year_name, lt.leave_code"); return $stmt->fetchAll(); }
 public function create(array $data): int { $stmt=$this->db->prepare("INSERT INTO {$this->table} (academic_year_id, leave_type_id, sanctioned_days) VALUES (:ay,:lt,:days)"); $stmt->execute([':ay'=>$data['academic_year_id'],':lt'=>$data['leave_type_id'],':days'=>$data['sanctioned_days']]); return (int)$this->db->lastInsertId(); }
 public function update(int $id, array $data): bool { $stmt=$this->db->prepare("UPDATE {$this->table} SET academic_year_id=:ay, leave_type_id=:lt, sanctioned_days=:days WHERE id=:id"); return $stmt->execute([':ay'=>$data['academic_year_id'],':lt'=>$data['leave_type_id'],':days'=>$data['sanctioned_days'],':id'=>$id]); }
 public function getByYearAndType(int $ay, int $lt): ?array { $stmt=$this->db->prepare("SELECT * FROM {$this->table} WHERE academic_year_id=:ay AND leave_type_id=:lt LIMIT 1"); $stmt->execute([':ay'=>$ay,':lt'=>$lt]); return $stmt->fetch()?:null; }
 public function getSanctionedByYear(int $ay): array { $stmt=$this->db->prepare("SELECT sl.*, lt.leave_code, lt.leave_name FROM {$this->table} sl JOIN leave_types lt ON sl.leave_type_id=lt.id WHERE sl.academic_year_id=:ay"); $stmt->execute([':ay'=>$ay]); return $stmt->fetchAll(); }
}
