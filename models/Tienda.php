<?php
declare(strict_types=1);
final class Tienda {
    public function __construct(private PDO $db) {}
    public function getAll(): array {
        $stmt=$this->db->prepare('SELECT * FROM tiendas ORDER BY id_tienda DESC');
        $stmt->execute(); return $stmt->fetchAll();
    }
    public function getById(int $id): ?array {
        $stmt=$this->db->prepare('SELECT * FROM tiendas WHERE id_tienda = :id');
        $stmt->execute(['id'=>$id]); return $stmt->fetch() ?: null;
    }
    public function create(array $data): bool {
        $stmt=$this->db->prepare('INSERT INTO tiendas (nombre_tienda, direccion, ciudad, telefono) VALUES (:nombre_tienda, :direccion, :ciudad, :telefono)');
        return $stmt->execute($this->validate($data));
    }
    public function update(int $id,array $data): bool {
        $stmt=$this->db->prepare('UPDATE tiendas SET nombre_tienda=:nombre_tienda, direccion=:direccion, ciudad=:ciudad, telefono=:telefono WHERE id_tienda=:id');
        return $stmt->execute($this->validate($data)+['id'=>$id]);
    }
    public function delete(int $id): bool {
        $stmt=$this->db->prepare('DELETE FROM tiendas WHERE id_tienda=:id');
        return $stmt->execute(['id'=>$id]);
    }
    public function count(): int {
        $stmt=$this->db->prepare('SELECT COUNT(*) FROM tiendas'); $stmt->execute(); return (int)$stmt->fetchColumn();
    }
    
    private function validate(array $data): array {
        $clean=[];
        $clean['nombre_tienda']=trim((string)($data['nombre_tienda']??''));
        if ($clean['nombre_tienda']==='' || mb_strlen($clean['nombre_tienda'])>150) throw new InvalidArgumentException('Nombre de la tienda: campo obligatorio; máximo 150 caracteres.');
        $clean['direccion']=trim((string)($data['direccion']??''));
        if (mb_strlen($clean['direccion'])>200) throw new InvalidArgumentException('Dirección: máximo 200 caracteres.');
        $clean['ciudad']=trim((string)($data['ciudad']??''));
        if (mb_strlen($clean['ciudad'])>100) throw new InvalidArgumentException('Ciudad: máximo 100 caracteres.');
        $clean['telefono']=trim((string)($data['telefono']??''));
        if (mb_strlen($clean['telefono'])>30) throw new InvalidArgumentException('Teléfono: máximo 30 caracteres.');
        
        return $clean;
    }
}
