<?php
class PedidoModel {
    private $db;

    public function __construct() {
        require_once BASE_PATH . 'config/supabase.php';
        $this->db = getSupabase();
    }

    public function getAll() {
        return $this->db->get('pedidos', ['select' => '*,usuarios(nombre,email)', 'order' => 'created_at.desc']);
    }

    public function getById($id) {
        $pedido = $this->db->get('pedidos', ['id' => 'eq.' . $id, 'select' => '*']);
        $items = $this->db->get('pedido_items', ['pedido_id' => 'eq.' . $id, 'select' => '*,productos(nombre,imagen)']);
        return ['pedido' => $pedido[0] ?? null, 'items' => $items];
    }

    public function create($data, $items) {
        $pedido = $this->db->post('pedidos', $data);
        if ($pedido && isset($pedido[0]['id'])) {
            foreach ($items as $item) {
                $item['pedido_id'] = $pedido[0]['id'];
                $this->db->post('pedido_items', $item);
            }
        }
        return $pedido;
    }

    public function updateEstado($id, $estado) {
        return $this->db->patch('pedidos', $id, ['estado' => $estado]);
    }

    public function getVentasPorMes() {
        // Obtener pedidos entregados agrupados por mes
        return $this->db->get('pedidos', [
            'select' => 'total,created_at',
            'estado' => 'eq.entregado',
            'order' => 'created_at.asc'
        ]);
    }

    public function getKPIs() {
        $pedidos = $this->db->get('pedidos', ['select' => 'total,estado']);
        $total_ventas = 0; $total_pedidos = count($pedidos); $pendientes = 0;
        foreach ($pedidos as $p) {
            if ($p['estado'] === 'entregado') $total_ventas += $p['total'];
            if ($p['estado'] === 'pendiente') $pendientes++;
        }
        $productos = $this->db->get('productos', ['select' => 'id']);
        return [
            'total_ventas' => $total_ventas,
            'total_pedidos' => $total_pedidos,
            'pedidos_pendientes' => $pendientes,
            'total_productos' => count($productos)
        ];
    }
}