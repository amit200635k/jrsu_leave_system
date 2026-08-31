<?php
namespace App\Models;
use PDO;
use App\Core\Database;
class Model {
 protected string $table;
 protected string $primaryKey='id';
 protected PDO $db;
 public function __construct(){ $this->db=Database::getPDO(); }
 protected function table(): string { return $this->table; }
 protected function pk(): string { return $this->primaryKey; }
 public function find(int $id): ?array { $stmt=$this->db->prepare("SELECT * FROM {$this->table} WHERE {$this->primaryKey} = :id"); $stmt->execute(['id'=>$id]); $row=$stmt->fetch(); return $row?:null; }
 public function all(): array { $stmt=$this->db->query("SELECT * FROM {$this->table}"); return $stmt->fetchAll(); }
 public function count(): int { $stmt=$this->db->query("SELECT COUNT(*) as c FROM {$this->table}"); return (int)$stmt->fetch()['c']; }
}
