<?php
namespace App\Repositories;
use PDO;
use App\Models\Model;
class AcademicYearRepository extends Model {
 protected string $table='academic_years';
 public function getAll(): array { $stmt=$this->db->query("SELECT * FROM {$this->table} ORDER BY start_date DESC"); return $stmt->fetchAll(); }
 public function getForDatatable(array $params): array {
  $draw=(int)($params['draw']??1); $start=(int)($params['start']??0); $len=(int)($params['length']??10); $search=$params['search']['value']??''; $col=$params['order'][0]['column']??0; $dir=$params['order'][0]['dir']??'asc';
  $cols=['id','year_name','start_date','end_date','is_current','is_active','created_at'];
  $total=$this->db->query("SELECT COUNT(*) FROM {$this->table}")->fetchColumn(); $recordsTotal=(int)$total;
  $where=''; $p2=[]; if($search){ $where="WHERE year_name LIKE :s1 OR start_date LIKE :s2 OR end_date LIKE :s3"; $p2[':s1']='%'.$search.'%'; $p2[':s2']='%'.$search.'%'; $p2[':s3']='%'.$search.'%'; }
  $fst=$this->db->prepare("SELECT COUNT(*) FROM {$this->table} $where"); foreach($p2 as $k=>$v) $fst->bindValue($k,$v); $fst->execute(); $recordsFiltered=(int)$fst->fetchColumn();
  $order=$cols[$col]??'id'; $orderDir=strtoupper($dir)==='DESC'?'DESC':'ASC';
  $sql="SELECT * FROM {$this->table} $where ORDER BY $order $orderDir LIMIT :st, :ln"; $stmt=$this->db->prepare($sql); foreach($p2 as $k=>$v) $stmt->bindValue($k,$v); $stmt->bindValue(':st',$start,PDO::PARAM_INT); $stmt->bindValue(':ln',$len,PDO::PARAM_INT); $stmt->execute(); $data=$stmt->fetchAll();
  foreach($data as &$row){
    $id=(int)$row['id']; $csrf=csrf_token();
    $row['is_current'] = $row['is_current'] ? '<span class="badge bg-success">Current</span>' : '<span class="badge bg-secondary">No</span>';
    $row['is_active'] = $row['is_active'] ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-danger">Inactive</span>';
    $row['action']='<a href="'.APP_URL.'academic-years/'.$id.'/edit" class="btn btn-sm btn-info">Edit</a> <form method="POST" style="display:inline" action="'.APP_URL.'academic-years/'.$id.'/deactivate" onsubmit="return confirm(\'Deactivate?\')"><input type="hidden" name="csrf_token" value="'.$csrf.'"><button class="btn btn-sm btn-danger">Deactivate</button></form>';
  }
  return ['draw'=>$draw,'recordsTotal'=>$recordsTotal,'recordsFiltered'=>$recordsFiltered,'data'=>$data];
 }
 public function create(array $data): int {
  $stmt=$this->db->prepare("INSERT INTO {$this->table} (year_name, start_date, end_date, is_current) VALUES (:name,:start,:end,:cur)");
  $stmt->execute([':name'=>$data['year_name'],':start'=>$data['start_date'],':end'=>$data['end_date'],':cur'=>$data['is_current']??0]);
  $id=(int)$this->db->lastInsertId();
  if(!empty($data['is_current'])) $this->db->exec("UPDATE {$this->table} SET is_current=0 WHERE id != $id");
  return $id;
 }
 public function update(int $id, array $data): bool {
  $stmt=$this->db->prepare("UPDATE {$this->table} SET year_name=:name, start_date=:start, end_date=:end, is_current=:cur WHERE id=:id");
  if(!empty($data['is_current'])) $this->db->exec("UPDATE {$this->table} SET is_current=0 WHERE id != $id");
  return $stmt->execute([':name'=>$data['year_name'],':start'=>$data['start_date'],':end'=>$data['end_date'],':cur'=>$data['is_current']??0,':id'=>$id]);
 }
 public function deactivate(int $id): bool { $stmt=$this->db->prepare("UPDATE {$this->table} SET is_active=0 WHERE id=:id"); return $stmt->execute([':id'=>$id]); }
 public function isOverlapping(string $start, string $end, ?int $excludeId=null): bool {
  $sql="SELECT COUNT(*) FROM {$this->table} WHERE ((start_date BETWEEN :s1 AND :e1) OR (end_date BETWEEN :s2 AND :e2) OR (start_date <= :s3 AND end_date >= :e3)) AND is_active=1";
  $params=[':s1'=>$start,':e1'=>$end,':s2'=>$start,':e2'=>$end,':s3'=>$start,':e3'=>$end];
  if($excludeId){ $sql.=" AND id != :id"; $params[':id']=$excludeId; }
  $stmt=$this->db->prepare($sql); $stmt->execute($params); return (int)$stmt->fetchColumn()>0;
 }
 public function getCurrent(): ?array { $stmt=$this->db->query("SELECT * FROM {$this->table} WHERE is_current=1 AND is_active=1 LIMIT 1"); return $stmt->fetch()?:null; }
 public function getActiveList(): array { $stmt=$this->db->query("SELECT * FROM {$this->table} WHERE is_active=1 ORDER BY start_date DESC"); return $stmt->fetchAll(); }
}
