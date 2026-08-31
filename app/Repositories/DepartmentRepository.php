<?php
namespace App\Repositories;
use PDO;
use App\Models\Model;
class DepartmentRepository extends Model {
 protected string $table='departments';
 public function getAll(): array { $stmt=$this->db->query("SELECT * FROM {$this->table} WHERE is_active=1 ORDER BY department_name"); return $stmt->fetchAll(); }
 public function getForDatatable(array $params): array {
  $draw=(int)($params['draw']??1); $start=(int)($params['start']??0); $len=(int)($params['length']??10); $search=$params['search']['value']??''; $col=$params['order'][0]['column']??0; $dir=$params['order'][0]['dir']??'asc';
  $cols=['id','department_code','department_name','is_active','created_at'];
  $total=$this->db->query("SELECT COUNT(*) FROM {$this->table}")->fetchColumn(); $recordsTotal=(int)$total;
  $where=''; $p2=[]; if($search){ $where="WHERE (department_code LIKE :s1 OR department_name LIKE :s2)"; $p2[':s1']='%'.$search.'%'; $p2[':s2']='%'.$search.'%'; }
  $fst=$this->db->prepare("SELECT COUNT(*) FROM {$this->table} $where"); foreach($p2 as $k=>$v) $fst->bindValue($k,$v); $fst->execute(); $recordsFiltered=(int)$fst->fetchColumn();
  $order=$cols[$col]??'id'; $orderDir=strtoupper($dir)==='DESC'?'DESC':'ASC';
  $sql="SELECT * FROM {$this->table} $where ORDER BY $order $orderDir LIMIT :st, :ln"; $stmt=$this->db->prepare($sql); foreach($p2 as $k=>$v) $stmt->bindValue($k,$v); $stmt->bindValue(':st',$start,PDO::PARAM_INT); $stmt->bindValue(':ln',$len,PDO::PARAM_INT); $stmt->execute(); $data=$stmt->fetchAll();
  foreach($data as &$row){
    $id=(int)$row['id'];
    $csrf=csrf_token();
    $row['action']='<a href="'.APP_URL.'departments/'.$id.'/edit" class="btn btn-sm btn-info">Edit</a> <form method="POST" style="display:inline" action="'.APP_URL.'departments/'.$id.'/deactivate" onsubmit="return confirm(\'Deactivate?\')"><input type="hidden" name="csrf_token" value="'.$csrf.'"><button class="btn btn-sm btn-danger">Deactivate</button></form>';
  }
  return ['draw'=>$draw,'recordsTotal'=>$recordsTotal,'recordsFiltered'=>$recordsFiltered,'data'=>$data];
 }
 public function create(array $data): int { $stmt=$this->db->prepare("INSERT INTO {$this->table} (department_code, department_name) VALUES (:code,:name)"); $stmt->execute([':code'=>$data['department_code'],':name'=>$data['department_name']]); return (int)$this->db->lastInsertId(); }
 public function update(int $id, array $data): bool { $stmt=$this->db->prepare("UPDATE {$this->table} SET department_code=:code, department_name=:name WHERE id=:id"); return $stmt->execute([':code'=>$data['department_code'],':name'=>$data['department_name'],':id'=>$id]); }
 public function deactivate(int $id): bool { $stmt=$this->db->prepare("UPDATE {$this->table} SET is_active=0 WHERE id=:id"); return $stmt->execute([':id'=>$id]); }
 public function findByCode(string $code): ?array { $stmt=$this->db->prepare("SELECT * FROM {$this->table} WHERE department_code=:code LIMIT 1"); $stmt->execute([':code'=>$code]); return $stmt->fetch()?:null; }
}
