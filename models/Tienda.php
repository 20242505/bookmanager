<?php
declare(strict_types=1);
final class Tienda {
    public function __construct(private PDO $db) {}
    public function getAll(): array {
        $stmt=$this->db->prepare('SELECT * FROM tiendas ORDER BY id_tienda ASC');
        $stmt->execute(); return $stmt->fetchAll();
    }
    public function getById(string $id): ?array {
        $stmt=$this->db->prepare('SELECT * FROM tiendas WHERE id_tienda=:id');
        $stmt->execute(['id'=>$id]); return $stmt->fetch() ?: null;
    }
    public function create(array $data): bool {
        $clean=$this->validate($data);
        if($this->getById($clean['id_tienda'])) throw new InvalidArgumentException('El código ya existe.');
        $stmt=$this->db->prepare('INSERT INTO tiendas (id_tienda, nombre_tienda, direcc_tienda, ciudad, estado, pais, cod_postal, terminos) VALUES (:id_tienda, :nombre_tienda, :direcc_tienda, :ciudad, :estado, :pais, :cod_postal, :terminos)');
        return $stmt->execute($clean);
    }
    public function update(string $id,array $data): bool {
        $data['id_tienda']=$id;
        $clean=$this->validate($data); unset($clean['id_tienda']);
        $stmt=$this->db->prepare('UPDATE tiendas SET nombre_tienda=:nombre_tienda, direcc_tienda=:direcc_tienda, ciudad=:ciudad, estado=:estado, pais=:pais, cod_postal=:cod_postal, terminos=:terminos WHERE id_tienda=:id');
        return $stmt->execute($clean+['id'=>$id]);
    }
    public function delete(string $id): bool {
        $stmt=$this->db->prepare('DELETE FROM tiendas WHERE id_tienda=:id');
        return $stmt->execute(['id'=>$id]);
    }
    public function count(): int {
        $stmt=$this->db->prepare('SELECT COUNT(*) FROM tiendas'); $stmt->execute(); return (int)$stmt->fetchColumn();
    }
    
    private function validate(array $data): array {
        $clean=[];
        $clean['id_tienda']=trim((string)($data['id_tienda']??''));
        if ($clean['id_tienda']==='' || mb_strlen($clean['id_tienda'])>4) throw new InvalidArgumentException('Código de tienda: campo obligatorio; máximo 4 caracteres.');
        $clean['nombre_tienda']=trim((string)($data['nombre_tienda']??''));
        if ($clean['nombre_tienda']==='' || mb_strlen($clean['nombre_tienda'])>40) throw new InvalidArgumentException('Nombre de la tienda: campo obligatorio; máximo 40 caracteres.');
        $clean['direcc_tienda']=trim((string)($data['direcc_tienda']??''));
        if ($clean['direcc_tienda']==='' || mb_strlen($clean['direcc_tienda'])>40) throw new InvalidArgumentException('Dirección: campo obligatorio; máximo 40 caracteres.');
        $clean['ciudad']=trim((string)($data['ciudad']??''));
        if ($clean['ciudad']==='' || mb_strlen($clean['ciudad'])>15) throw new InvalidArgumentException('Ciudad: campo obligatorio; máximo 15 caracteres.');
        $clean['estado']=trim((string)($data['estado']??''));
        if ($clean['estado']==='' || mb_strlen($clean['estado'])>2) throw new InvalidArgumentException('Estado: campo obligatorio; máximo 2 caracteres.');
        $clean['pais']=trim((string)($data['pais']??''));
        if ($clean['pais']==='' || mb_strlen($clean['pais'])>3) throw new InvalidArgumentException('País: campo obligatorio; máximo 3 caracteres.');
        $clean['cod_postal']=trim((string)($data['cod_postal']??''));
        if ($clean['cod_postal']==='' || mb_strlen($clean['cod_postal'])>5) throw new InvalidArgumentException('Código postal: campo obligatorio; máximo 5 caracteres.');
        $clean['terminos']=trim((string)($data['terminos']??''));
        if ($clean['terminos']==='' || mb_strlen($clean['terminos'])>6) throw new InvalidArgumentException('Términos: campo obligatorio; máximo 6 caracteres.');
        if(!preg_match('/^[A-Za-z0-9_-]{1,4}$/D',$clean['id_tienda'])) throw new InvalidArgumentException('Código no válido.');
        
        return $clean;
    }
}
