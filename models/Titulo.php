<?php
declare(strict_types=1);
final class Titulo {
    public function __construct(private PDO $db) {}
    public function getAll(): array {
        $stmt=$this->db->prepare('SELECT t.*, p.nombre_pub FROM titulos t LEFT JOIN publicadores p ON p.id_pub=t.id_pub ORDER BY t.id_titulo ASC');
        $stmt->execute(); return $stmt->fetchAll();
    }
    public function getById(string $id): ?array {
        $stmt=$this->db->prepare('SELECT t.*, p.nombre_pub FROM titulos t LEFT JOIN publicadores p ON p.id_pub=t.id_pub WHERE t.id_titulo=:id');
        $stmt->execute(['id'=>$id]); return $stmt->fetch() ?: null;
    }
    public function create(array $data): bool {
        $clean=$this->validate($data);
        if($this->getById($clean['id_titulo'])) throw new InvalidArgumentException('El código ya existe.');
        $stmt=$this->db->prepare('INSERT INTO titulos (id_titulo, titulo, tipo, id_pub, precio, avance, total_ventas, notas, fecha_pub, contrato) VALUES (:id_titulo, :titulo, :tipo, :id_pub, :precio, :avance, :total_ventas, :notas, :fecha_pub, :contrato)');
        return $stmt->execute($clean);
    }
    public function update(string $id,array $data): bool {
        $data['id_titulo']=$id;
        $clean=$this->validate($data); unset($clean['id_titulo']);
        $stmt=$this->db->prepare('UPDATE titulos SET titulo=:titulo, tipo=:tipo, id_pub=:id_pub, precio=:precio, avance=:avance, total_ventas=:total_ventas, notas=:notas, fecha_pub=:fecha_pub, contrato=:contrato WHERE id_titulo=:id');
        return $stmt->execute($clean+['id'=>$id]);
    }
    public function delete(string $id): bool {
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
        $clean['id_titulo']=trim((string)($data['id_titulo']??''));
        if ($clean['id_titulo']==='' || mb_strlen($clean['id_titulo'])>6) throw new InvalidArgumentException('Código de título: campo obligatorio; máximo 6 caracteres.');
        $clean['titulo']=trim((string)($data['titulo']??''));
        if ($clean['titulo']==='' || mb_strlen($clean['titulo'])>60) throw new InvalidArgumentException('Título del libro: campo obligatorio; máximo 60 caracteres.');
        $clean['tipo']=trim((string)($data['tipo']??''));
        if ($clean['tipo']==='' || mb_strlen($clean['tipo'])>15) throw new InvalidArgumentException('Categoría: campo obligatorio; máximo 15 caracteres.');
        $clean['notas']=trim((string)($data['notas']??''));
        if (mb_strlen($clean['notas'])>255) throw new InvalidArgumentException('Notas: máximo 255 caracteres.');
        if(!preg_match('/^[A-Za-z0-9_-]{1,6}$/D',$clean['id_titulo'])) throw new InvalidArgumentException('Código no válido.');
        $pub=trim((string)($data['id_pub']??''));
        if(!in_array($pub,array_map('strval',array_column($this->getPublicadores(),'id_pub')),true)) throw new InvalidArgumentException('Seleccione una editorial válida.');
        $clean['id_pub']=$pub;
        foreach(['precio','avance'] as $field) {
            $v=trim((string)($data[$field]??''));
            if($v!==''&&!preg_match('/^\d{1,12}(\.\d{1,2})?$/D',$v)) throw new InvalidArgumentException('El importe debe ser no negativo y tener hasta dos decimales.');
            $clean[$field]=$v===''?null:$v;
        }
        $sales=trim((string)($data['total_ventas']??''));
        if($sales!==''&&(!ctype_digit($sales)||(float)$sales>2147483647)) throw new InvalidArgumentException('Total de ventas inválido.');
        $clean['total_ventas']=$sales===''?null:(int)$sales;
        $date=str_replace('T',' ',trim((string)($data['fecha_pub']??'')));
        if(strlen($date)===16) $date.=':00';
        $dt=DateTimeImmutable::createFromFormat('!Y-m-d H:i:s',$date);
        if(!$dt||$dt->format('Y-m-d H:i:s')!==$date) throw new InvalidArgumentException('Fecha de publicación inválida.');
        $contract=(string)($data['contrato']??'');
        if(!in_array($contract,['0','1'],true)) throw new InvalidArgumentException('Seleccione el estado del contrato.');
        $clean+=['fecha_pub'=>$date,'contrato'=>$contract];
        return $clean;
    }
}
