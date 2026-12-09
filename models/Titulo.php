<?php
declare(strict_types=1);
final class Titulo {
    public function __construct(private PDO $db) {}
    public function getAll(): array {
        $stmt=$this->db->prepare('SELECT t.*, p.nombre_pub FROM titulos t JOIN publicadores p ON p.id_pub=t.id_pub ORDER BY t.id_titulo DESC');
        $stmt->execute(); return $stmt->fetchAll();
    }
    public function getById(int $id): ?array {
        $stmt=$this->db->prepare('SELECT t.*, p.nombre_pub FROM titulos t JOIN publicadores p ON p.id_pub=t.id_pub WHERE t.id_titulo = :id');
        $stmt->execute(['id'=>$id]); return $stmt->fetch() ?: null;
    }
    public function create(array $data): bool {
        $stmt=$this->db->prepare('INSERT INTO titulos (titulo, tipo, id_pub, precio, fecha_pub) VALUES (:titulo, :tipo, :id_pub, :precio, :fecha_pub)');
        return $stmt->execute($this->validate($data));
    }
    public function update(int $id,array $data): bool {
        $stmt=$this->db->prepare('UPDATE titulos SET titulo=:titulo, tipo=:tipo, id_pub=:id_pub, precio=:precio, fecha_pub=:fecha_pub WHERE id_titulo=:id');
        return $stmt->execute($this->validate($data)+['id'=>$id]);
    }
    public function delete(int $id): bool {
        $stmt=$this->db->prepare('DELETE FROM titulos WHERE id_titulo=:id');
        return $stmt->execute(['id'=>$id]);
    }
    public function count(): int {
        $stmt=$this->db->prepare('SELECT COUNT(*) FROM titulos'); $stmt->execute(); return (int)$stmt->fetchColumn();
    }
    public function getPublicadores(): array {
        $stmt=$this->db->prepare('SELECT id_pub,nombre_pub FROM publicadores ORDER BY nombre_pub');
        $stmt->execute(); return $stmt->fetchAll();
    }
    private function validate(array $data): array {
        $clean=[];
        $clean['titulo']=trim((string)($data['titulo']??''));
        if ($clean['titulo']==='' || mb_strlen($clean['titulo'])>200) throw new InvalidArgumentException('Título del libro: campo obligatorio; máximo 200 caracteres.');
        $clean['tipo']=trim((string)($data['tipo']??''));
        if ($clean['tipo']==='' || mb_strlen($clean['tipo'])>80) throw new InvalidArgumentException('Categoría: campo obligatorio; máximo 80 caracteres.');
        $id=filter_var($data['id_pub']??null,FILTER_VALIDATE_INT,['options'=>['min_range'=>1]]);
        $publishers=array_column($this->getPublicadores(),'id_pub');
        if (!$id || !in_array((int)$id,array_map('intval',$publishers),true)) throw new InvalidArgumentException('Seleccione una editorial válida.');
        $price=trim((string)($data['precio']??''));
        if (!preg_match('/^\d{1,8}(\.\d{1,2})?$/D',$price)) throw new InvalidArgumentException('Ingrese un precio válido no negativo con hasta dos decimales.');
        $date=trim((string)($data['fecha_pub']??''));
        if ($date!=='' && (!preg_match('/^\d{4}-\d{2}-\d{2}$/D',$date) || !checkdate((int)substr($date,5,2),(int)substr($date,8,2),(int)substr($date,0,4)))) throw new InvalidArgumentException('Fecha inválida.');
        $clean+=['id_pub'=>$id,'precio'=>$price,'fecha_pub'=>$date===''?null:$date];
        return $clean;
    }
}
