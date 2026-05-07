<?php
class UsuarioModel {
    private $db;

    public function __construct() {
        require_once BASE_PATH . 'config/supabase.php';
        $this->db = getSupabase();
    }

    public function getByEmail($email) {
        $result = $this->db->get('usuarios', ['email' => 'eq.' . $email]);
        return $result[0] ?? null;
    }

    public function create($data) {
        $data['password'] = password_hash($data['password'], PASSWORD_BCRYPT);
        return $this->db->post('usuarios', $data);
    }

    public function getAll() { return $this->db->get('usuarios', ['select' => 'id,nombre,email,rol,created_at']); }
    public function updateRol($id, $rol) { return $this->db->patch('usuarios', $id, ['rol' => $rol]); }
}