<?php
class Usuario {
    private $conn;
    private $table = 'usuarios';

    // Propiedades
    public $id;
    public $nombres;
    public $email;
    public $usuario;
    public $password;
    public $foto_perfil;
    public $fecha_registro;
    public $rol;
    public $created_at;
    public $updated_at;

    // Constructor con conexión a la base de datos
    public function __construct($db) {
        $this->conn = $db;
    }

    // Crear usuario
    public function crear() {
        $query = "INSERT INTO " . $this->table . " 
                  (nombres, email, usuario, password, foto_perfil, rol) 
                  VALUES (:nombres, :email, :usuario, :password, :foto_perfil, :rol)";

        $stmt = $this->conn->prepare($query);

        // Limpiar datos
        $this->nombres = htmlspecialchars(strip_tags($this->nombres));
        $this->email = htmlspecialchars(strip_tags($this->email));
        $this->usuario = htmlspecialchars(strip_tags($this->usuario));
        $this->password = password_hash($this->password, PASSWORD_BCRYPT);
        $this->rol = htmlspecialchars(strip_tags($this->rol));

        // Bind de parámetros
        $stmt->bindParam(':nombres', $this->nombres);
        $stmt->bindParam(':email', $this->email);
        $stmt->bindParam(':usuario', $this->usuario);
        $stmt->bindParam(':password', $this->password);
        $stmt->bindParam(':foto_perfil', $this->foto_perfil, PDO::PARAM_NULL);
        $stmt->bindParam(':rol', $this->rol);

        if ($stmt->execute()) {
            return true;
        }

        return false;
    }

    // Leer todos los usuarios
    public function leer() {
        $query = "SELECT id, nombres, email, usuario, rol, foto_perfil,
                  DATE_FORMAT(fecha_registro, '%d/%m/%Y %H:%i') as registro
                  FROM " . $this->table . " 
                  ORDER BY id DESC";

        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        return $stmt;
    }

    // Leer un solo usuario
    public function leerUno() {
        $query = "SELECT id, nombres, email, usuario, rol, foto_perfil,
                  DATE_FORMAT(fecha_registro, '%d/%m/%Y %H:%i') as registro,
                  DATE_FORMAT(created_at, '%d/%m/%Y %H:%i') as creado,
                  DATE_FORMAT(updated_at, '%d/%m/%Y %H:%i') as actualizado
                  FROM " . $this->table . " 
                  WHERE id = :id 
                  LIMIT 1";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $this->id);
        $stmt->execute();

        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row) {
            $this->nombres = $row['nombres'];
            $this->email = $row['email'];
            $this->usuario = $row['usuario'];
            $this->rol = $row['rol'];
            $this->foto_perfil = $row['foto_perfil'];
            $this->fecha_registro = $row['registro'];
            $this->created_at = $row['creado'];
            $this->updated_at = $row['actualizado'];
            return true;
        }

        return false;
    }

    // Actualizar usuario
    public function actualizar() {
        // Si se proporciona una nueva contraseña
        if (!empty($this->password)) {
            $query = "UPDATE " . $this->table . " 
                      SET nombres = :nombres,
                          email = :email,
                          usuario = :usuario,
                          password = :password,
                          rol = :rol
                      WHERE id = :id";
        } else {
            // Sin cambiar la contraseña
            $query = "UPDATE " . $this->table . " 
                      SET nombres = :nombres,
                          email = :email,
                          usuario = :usuario,
                          rol = :rol
                      WHERE id = :id";
        }

        $stmt = $this->conn->prepare($query);

        // Limpiar datos
        $this->nombres = htmlspecialchars(strip_tags($this->nombres));
        $this->email = htmlspecialchars(strip_tags($this->email));
        $this->usuario = htmlspecialchars(strip_tags($this->usuario));
        $this->rol = htmlspecialchars(strip_tags($this->rol));
        $this->id = htmlspecialchars(strip_tags($this->id));

        // Bind de parámetros
        $stmt->bindParam(':nombres', $this->nombres);
        $stmt->bindParam(':email', $this->email);
        $stmt->bindParam(':usuario', $this->usuario);
        $stmt->bindParam(':rol', $this->rol);
        $stmt->bindParam(':id', $this->id);

        // Si hay nueva contraseña, hashearla y agregarla
        if (!empty($this->password)) {
            $this->password = password_hash($this->password, PASSWORD_BCRYPT);
            $stmt->bindParam(':password', $this->password);
        }

        if ($stmt->execute()) {
            return true;
        }

        return false;
    }

    // Eliminar usuario
    public function eliminar() {
        $query = "DELETE FROM " . $this->table . " WHERE id = :id";

        $stmt = $this->conn->prepare($query);

        $this->id = htmlspecialchars(strip_tags($this->id));
        $stmt->bindParam(':id', $this->id);

        if ($stmt->execute()) {
            return true;
        }

        return false;
    }

    // Verificar si el email ya existe
    public function emailExiste() {
        $query = "SELECT id FROM " . $this->table . " 
                  WHERE email = :email AND id != :id 
                  LIMIT 1";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':email', $this->email);
        $stmt->bindParam(':id', $this->id);
        $stmt->execute();

        return $stmt->rowCount() > 0;
    }

    // Verificar si el usuario ya existe
    public function usuarioExiste() {
        $query = "SELECT id FROM " . $this->table . " 
                  WHERE usuario = :usuario AND id != :id 
                  LIMIT 1";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':usuario', $this->usuario);
        $stmt->bindParam(':id', $this->id);
        $stmt->execute();

        return $stmt->rowCount() > 0;
    }

    // Autenticar usuario (login)
    public function login() {
        $query = "SELECT id, nombres, email, usuario, password, rol, foto_perfil
                  FROM " . $this->table . " 
                  WHERE usuario = :usuario OR email = :email 
                  LIMIT 1";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':usuario', $this->usuario);
        $stmt->bindParam(':email', $this->usuario); // Permitir login con email también
        $stmt->execute();

        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row && password_verify($this->password, $row['password'])) {
            $this->id = $row['id'];
            $this->nombres = $row['nombres'];
            $this->email = $row['email'];
            $this->usuario = $row['usuario'];
            $this->rol = $row['rol'];
            $this->foto_perfil = $row['foto_perfil'];
            return true;
        }

        return false;
    }

    // Actualizar foto de perfil
    public function actualizarFoto() {
        $query = "UPDATE " . $this->table . " 
                  SET foto_perfil = :foto_perfil 
                  WHERE id = :id";

        $stmt = $this->conn->prepare($query);

        $this->foto_perfil = htmlspecialchars(strip_tags($this->foto_perfil));
        $this->id = htmlspecialchars(strip_tags($this->id));

        $stmt->bindParam(':foto_perfil', $this->foto_perfil);
        $stmt->bindParam(':id', $this->id);

        return $stmt->execute();
    }
}
?>