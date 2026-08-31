<?php
namespace App\Repositories;
use PDO;

use App\Models\Model;

class AuditLogRepository extends Model
{
    protected string $table = 'audit_logs';

    public function create(array $data): int
    {
        $stmt = $this->db->prepare(
            "INSERT INTO {$this->table} (user_id, action, module, record_id, old_values, new_values, ip_address, user_agent) VALUES (:uid, :action, :module, :rid, :old, :new, :ip, :ua)"
        );
        $stmt->execute([
            ':uid' => $data['user_id'] ?? null, ':action' => $data['action'], ':module' => $data['module'],
            ':rid' => $data['record_id'] ?? null, ':old' => $data['old_values'] ?? null, ':new' => $data['new_values'] ?? null,
            ':ip' => $data['ip_address'] ?? null, ':ua' => $data['user_agent'] ?? null,
        ]);
        return (int)$this->db->lastInsertId();
    }

    public function getForDatatable(array $params): array
    {
        $draw = (int)($params['draw'] ?? 1);
        $start = (int)($params['start'] ?? 0);
        $length = (int)($params['length'] ?? 10);
        $search = $params['search']['value'] ?? '';
        $orderCol = $params['order'][0]['column'] ?? 0;
        $orderDir = $params['order'][0]['dir'] ?? 'asc';
        $columns = ['id', 'action', 'module', 'record_id', 'ip_address', 'created_at'];

        $totalStmt = $this->db->query("SELECT COUNT(*) FROM {$this->table}");
        $recordsTotal = (int)$totalStmt->fetchColumn();

        $where = '';
        $params2 = [];
        if ($search) {
            $where = "WHERE action LIKE :s1 OR module LIKE :s2";
            $params2[':s1'] = '%' . $search . '%'; $params2[':s2'] = '%' . $search . '%';
        }
        $userId = $params['user_id'] ?? null;
        if ($userId) { $where .= ' AND user_id = :uid'; $params2[':uid'] = $userId; }

        $filteredStmt = $this->db->prepare("SELECT COUNT(*) FROM {$this->table} $where");
        foreach ($params2 as $k => $v) $filteredStmt->bindValue($k, $v);
        $filteredStmt->execute();
        $recordsFiltered = (int)$filteredStmt->fetchColumn();

        $orderColName = $columns[$orderCol] ?? 'id';
        $orderDir = strtoupper($orderDir) === 'DESC' ? 'DESC' : 'ASC';
        $sql = "SELECT * FROM {$this->table} $where ORDER BY $orderColName $orderDir LIMIT :start, :length";
        $stmt = $this->db->prepare($sql);
        foreach ($params2 as $k => $v) $stmt->bindValue($k, $v);
        $stmt->bindValue(':start', $start, PDO::PARAM_INT);
        $stmt->bindValue(':length', $length, PDO::PARAM_INT);
        $stmt->execute();
        $data = $stmt->fetchAll();

        return ['draw' => $draw, 'recordsTotal' => $recordsTotal, 'recordsFiltered' => $recordsFiltered, 'data' => $data];
    }
}
