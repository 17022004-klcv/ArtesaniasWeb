<?php
// model/modelUsuario.php
class Usuario {
    private $conn;
    private $table = 'usuarios';

    public $id;
    public $usuario;
    public $password;
    public $nombres;
    public $email;
    public $foto_perfil;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Validar credenciales de login
    public function login($usuario, $password) {
        $query = "SELECT id, usuario, password, nombres, email, foto_perfil, rol 
                  FROM " . $this->table . " 
                  WHERE usuario = :usuario 
                  LIMIT 1";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':usuario', $usuario);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            
            // Verificar la contraseña
            if (password_verify($password, $row['password'])) {
                return $row;
            }
        }
        return false;
    }

    // Obtener usuario por ID
    public function obtenerPorId($id) {
        $query = "SELECT id, usuario, nombres, email, foto_perfil, fecha_registro 
                  FROM " . $this->table . " 
                  WHERE id = :id 
                  LIMIT 1";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Verificar si el usuario existe (excluyendo el ID actual)
    public function usuarioExiste($usuario, $excluir_id = null) {
        $query = "SELECT id FROM " . $this->table . " WHERE usuario = :usuario";
        
        if ($excluir_id) {
            $query .= " AND id != :id";
        }
        
        $query .= " LIMIT 1";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':usuario', $usuario);
        
        if ($excluir_id) {
            $stmt->bindParam(':id', $excluir_id);
        }
        
        $stmt->execute();
        return $stmt->rowCount() > 0;
    }

    // Verificar si el email existe (excluyendo el ID actual)
    public function emailExiste($email, $excluir_id = null) {
        $query = "SELECT id FROM " . $this->table . " WHERE email = :email";
        
        if ($excluir_id) {
            $query .= " AND id != :id";
        }
        
        $query .= " LIMIT 1";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':email', $email);
        
        if ($excluir_id) {
            $stmt->bindParam(':id', $excluir_id);
        }
        
        $stmt->execute();
        return $stmt->rowCount() > 0;
    }

    // Registrar nuevo usuario
    public function registrar($usuario, $password, $nombres, $email) {
        $query = "INSERT INTO " . $this->table . " 
                  (usuario, password, nombres, email, fecha_registro) 
                  VALUES (:usuario, :password, :nombres, :email, NOW())";
        
        $stmt = $this->conn->prepare($query);
        
        // Encriptar contraseña
        $password_hash = password_hash($password, PASSWORD_DEFAULT);
        
        $stmt->bindParam(':usuario', $usuario);
        $stmt->bindParam(':password', $password_hash);
        $stmt->bindParam(':nombres', $nombres);
        $stmt->bindParam(':email', $email);

        return $stmt->execute();
    }

    // Actualizar perfil
    public function actualizar() {
        // Construir la consulta dinámicamente
        $query = "UPDATE " . $this->table . " 
                  SET usuario = :usuario, 
                      nombres = :nombres, 
                      email = :email";
        
        // Si hay nueva contraseña, incluirla
        if (!empty($this->password)) {
            $query .= ", password = :password";
        }
        
        // Si hay nueva foto, incluirla
        if (!empty($this->foto_perfil)) {
            $query .= ", foto_perfil = :foto_perfil";
        }
        
        $query .= " WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        
        // Bind de parámetros básicos
        $stmt->bindParam(':usuario', $this->usuario);
        $stmt->bindParam(':nombres', $this->nombres);
        $stmt->bindParam(':email', $this->email);
        $stmt->bindParam(':id', $this->id);
        
        // Bind condicionales
        if (!empty($this->password)) {
            $password_hash = password_hash($this->password, PASSWORD_DEFAULT);
            $stmt->bindParam(':password', $password_hash);
        }
        
        if (!empty($this->foto_perfil)) {
            $stmt->bindParam(':foto_perfil', $this->foto_perfil);
        }
        
        return $stmt->execute();
    }
}
?>