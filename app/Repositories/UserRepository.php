<?php
namespace App\Repositories;
use PDO;
use App\Models\Model;
class UserRepository extends Model {
 protected string $table='users';
 public function findByUsername(string $u): ?array { $stmt=$this->db->prepare("SELECT * FROM {$this->table} WHERE username=:u LIMIT 1"); $stmt->execute([':u'=>$u]); return $stmt->fetch()?:null; }
 public function getAllForDatatable(array $params): array {
  $draw=(int)($params['draw']??1); $start=(int)($params['start']??0); $len=(int)($params['length']??10); $search=$params['search']['value']??''; $col=$params['order'][0]['column']??0; $dir=$params['order'][0]['dir']??'asc';
  $cols=['id','username','full_name','role','is_active','created_at'];
  $total=$this->db->query("SELECT COUNT(*) FROM {$this->table}")->fetchColumn(); $recordsTotal=(int)$total;
  $where=''; $p2=[]; if($search){ $where="WHERE username LIKE :s1 OR full_name LIKE :s2 OR role LIKE :s3"; $p2[':s1']='%'.$search.'%'; $p2[':s2']='%'.$search.'%'; $p2[':s3']='%'.$search.'%'; }
  $fst=$this->db->prepare("SELECT COUNT(*) FROM {$this->table} $where"); foreach($p2 as $k=>$v) $fst->bindValue($k,$v); $fst->execute(); $recordsFiltered=(int)$fst->fetchColumn();
  $order=$cols[$col]??'id'; $orderDir=strtoupper($dir)==='DESC'?'DESC':'ASC';
  $sql="SELECT * FROM {$this->table} $where ORDER BY $order $orderDir LIMIT :st, :ln"; $stmt=$this->db->prepare($sql); foreach($p2 as $k=>$v) $stmt->bindValue($k,$v); $stmt->bindValue(':st',$start,PDO::PARAM_INT); $stmt->bindValue(':ln',$len,PDO::PARAM_INT); $stmt->execute(); $data=$stmt->fetchAll();
  foreach($data as &$row){ $id=(int)$row['id']; $csrf=csrf_token(); $row['is_active']=$row['is_active']?'<span class="badge bg-success">Active</span>':'<span class="badge bg-danger">Inactive</span>'; $row['action']='<a href="'.APP_URL.'users/'.$id.'/edit" class="btn btn-sm btn-info">Edit</a> <form method="POST" style="display:inline" action="'.APP_URL.'users/'.$id.'/deactivate" onsubmit="return confirm(\'Deactivate?\')"><input type="hidden" name="csrf_token" value="'.$csrf.'"><button class="btn btn-sm btn-danger">Deactivate</button></form>'; }
  return ['draw'=>$draw,'recordsTotal'=>$recordsTotal,'recordsFiltered'=>$recordsFiltered,'data'=>$data];
 }
 public function create(array $data): int { $h=password_hash($data['password'],PASSWORD_ARGON2ID); $stmt=$this->db->prepare("INSERT INTO {$this->table} (username, password_hash, full_name, email, role, faculty_id) VALUES (:u,:h,:n,:e,:r,:fid)"); $stmt->execute([':u'=>$data['username'],':h'=>$h,':n'=>$data['full_name'],':e'=>$data['email']??null,':r'=>$data['role'],':fid'=>$data['faculty_id']??null]); return (int)$this->db->lastInsertId(); }
 public function update(int $id, array $data): bool { $set=['full_name=:n','email=:e','role=:r']; $p=[':n'=>$data['full_name'],':e'=>$data['email']??null,':r'=>$data['role'],':id'=>$id]; if(!empty($data['password'])){ $set[]='password_hash=:h'; $p[':h']=password_hash($data['password'],PASSWORD_ARGON2ID); } if(isset($data['faculty_id'])){ $set[]='faculty_id=:fid'; $p[':fid']=$data['faculty_id']; } $sql="UPDATE {$this->table} SET ".implode(',',$set)." WHERE id=:id"; $stmt=$this->db->prepare($sql); return $stmt->execute($p); }
 public function deactivate(int $id): bool { $stmt=$this->db->prepare("UPDATE {$this->table} SET is_active=0 WHERE id=:id"); return $stmt->execute([':id'=>$id]); }
 public function updateLastLogin(int $id): bool { $stmt=$this->db->prepare("UPDATE {$this->table} SET last_login_at=NOW(), last_login_ip=:ip, failed_login_attempts=0 WHERE id=:id"); return $stmt->execute([':id'=>$id,':ip'=>$_SERVER['REMOTE_ADDR']??'unknown']); }
 public function incrementFailedLogin(string $u): bool { $stmt=$this->db->prepare("UPDATE {$this->table} SET failed_login_attempts=failed_login_attempts+1 WHERE username=:u"); return $stmt->execute([':u'=>$u]); }
 public function resetFailedLogin(string $u): bool { $stmt=$this->db->prepare("UPDATE {$this->table} SET failed_login_attempts=0 WHERE username=:u"); return $stmt->execute([':u'=>$u]); }
 public function getFacultiesWithoutUser(): array { $stmt=$this->db->query("SELECT f.* FROM faculty f LEFT JOIN users u ON f.id=u.faculty_id WHERE u.id IS NULL AND f.is_active=1 ORDER BY f.full_name"); return $stmt->fetchAll(); }
 public function getAll(): array { $stmt=$this->db->query("SELECT * FROM {$this->table} ORDER BY full_name"); return $stmt->fetchAll(); }
}
