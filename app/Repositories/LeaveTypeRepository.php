<?php
namespace App\Repositories;
use PDO;
use App\Models\Model;
class LeaveTypeRepository extends Model {
 protected string $table='leave_types';
 public function getAll(): array { $stmt=$this->db->query("SELECT * FROM {$this->table} WHERE is_active=1 ORDER BY leave_name"); return $stmt->fetchAll(); }
 public function getForDatatable(array $params): array {
  $draw=(int)($params['draw']??1); $start=(int)($params['start']??0); $len=(int)($params['length']??10); $search=$params['search']['value']??''; $col=$params['order'][0]['column']??0; $dir=$params['order'][0]['dir']??'asc';
  $cols=['id','leave_code','leave_name','description','is_active','created_at'];
  $total=$this->db->query("SELECT COUNT(*) FROM {$this->table}")->fetchColumn(); $recordsTotal=(int)$total;
  $where=''; $p2=[]; if($search){ $where="WHERE leave_code LIKE :s1 OR leave_name LIKE :s2"; $p2[':s1']='%'.$search.'%'; $p2[':s2']='%'.$search.'%'; }
  $fst=$this->db->prepare("SELECT COUNT(*) FROM {$this->table} $where"); foreach($p2 as $k=>$v) $fst->bindValue($k,$v); $fst->execute(); $recordsFiltered=(int)$fst->fetchColumn();
  $order=$cols[$col]??'id'; $orderDir=strtoupper($dir)==='DESC'?'DESC':'ASC';
  $sql="SELECT * FROM {$this->table} $where ORDER BY $order $orderDir LIMIT :st, :ln"; $stmt=$this->db->prepare($sql); foreach($p2 as $k=>$v) $stmt->bindValue($k,$v); $stmt->bindValue(':st',$start,PDO::PARAM_INT); $stmt->bindValue(':ln',$len,PDO::PARAM_INT); $stmt->execute(); $data=$stmt->fetchAll();
  foreach($data as &$row){ $id=(int)$row['id']; $csrf=csrf_token(); $row['is_active']=$row['is_active']?'<span class="badge bg-success">Active</span>':'<span class="badge bg-danger">Inactive</span>'; $row['action']='<a href="'.APP_URL.'leave-types/'.$id.'/edit" class="btn btn-sm btn-info">Edit</a> <form method="POST" style="display:inline" action="'.APP_URL.'leave-types/'.$id.'/deactivate" onsubmit="return confirm(\'Deactivate?\')"><input type="hidden" name="csrf_token" value="'.$csrf.'"><button class="btn btn-sm btn-danger">Deactivate</button></form>'; }
  return ['draw'=>$draw,'recordsTotal'=>$recordsTotal,'recordsFiltered'=>$recordsFiltered,'data'=>$data];
 }
 public function create(array $data): int { $stmt=$this->db->prepare("INSERT INTO {$this->table} (leave_code, leave_name, description) VALUES (:code,:name,:desc)"); $stmt->execute([':code'=>$data['leave_code'],':name'=>$data['leave_name'],':desc'=>$data['description']??null]); return (int)$this->db->lastInsertId(); }
 public function update(int $id, array $data): bool { $stmt=$this->db->prepare("UPDATE {$this->table} SET leave_code=:code, leave_name=:name, description=:desc WHERE id=:id"); return $stmt->execute([':code'=>$data['leave_code'],':name'=>$data['leave_name'],':desc'=>$data['description']??null,':id'=>$id]); }
 public function deactivate(int $id): bool { $stmt=$this->db->prepare("UPDATE {$this->table} SET is_active=0 WHERE id=:id"); return $stmt->execute([':id'=>$id]); }
 public function findByCode(string $code): ?array { $stmt=$this->db->prepare("SELECT * FROM {$this->table} WHERE leave_code=:code LIMIT 1"); $stmt->execute([':code'=>$code]); return $stmt->fetch()?:null; }
 public function getActiveList(): array { $stmt=$this->db->query("SELECT * FROM {$this->table} WHERE is_active=1 ORDER BY leave_name"); return $stmt->fetchAll(); }
}
