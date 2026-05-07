<?php
class ProductoModel {
    private $db;

    public function __construct() {
        require_once BASE_PATH . 'config/supabase.php';
        $this->db = getSupabase();
    }

    public function getAll($filtros = []) {
        $params = ['select' => '*,categorias(nombre),marcas(nombre)'];
        if (!empty($filtros['categoria'])) $params['categoria_id'] = 'eq.' . $filtros['categoria'];
        if (!empty($filtros['busqueda'])) $params['nombre'] = 'ilike.*' . $filtros['busqueda'] . '*';
        return $this->db->get('productos', $params);
    }

    public function getById($id) {
        $result = $this->db->get('productos', [
            'select' => '*,categorias(nombre),marcas(nombre)',
            'id' => 'eq.' . $id
        ]);
        return $result[0] ?? null;
    }

    public function getDestacados() {
        return $this->db->get('productos', [
            'select' => '*,categorias(nombre)',
            'destacado' => 'eq.true',
            'limit' => 6
        ]);
    }

    public function create($data) { return $this->db->post('productos', $data); }
    public function update($id, $data) { return $this->db->patch('productos', $id, $data); }
    public function delete($id) { return $this->db->delete('productos', $id); }

    public function getCategorias() { return $this->db->get('categorias', []); }
    public function getMarcas() { return $this->db->get('marcas', []); }
}