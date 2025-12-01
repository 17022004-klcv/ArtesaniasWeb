<?php
class Producto
{
    private $conn;
    private $table = "producto";
    private $tableImagenes = "imagenes_productos";

    public function __construct($db)
    {
        $this->conn = $db;
    }

    /**
     * Obtener todos los productos con sus imágenes
     */
    public function obtenerTodos()
    {
        try {
            $sql = "SELECT p.*, 
                    GROUP_CONCAT(ip.ruta_imagen) as imagenes
                    FROM {$this->table} p
                    LEFT JOIN {$this->tableImagenes} ip ON p.id = ip.id_producto
                    GROUP BY p.id
                    ORDER BY p.id DESC";
            
            $stmt = $this->conn->prepare($sql);
            $stmt->execute();
            $productos = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            // Convertir imagenes separadas por coma a JSON
            foreach ($productos as &$producto) {
                if (!empty($producto['imagenes'])) {
                    $imagenesArray = explode(',', $producto['imagenes']);
                    $producto['imagenes'] = json_encode($imagenesArray);
                } else {
                    $producto['imagenes'] = '[]';
                }
            }
            
            return $productos;
        } catch (PDOException $e) {
            error_log("Error en obtenerTodos: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Obtener producto por ID con sus imágenes
     */
    public function obtenerPorId($id)
    {
        try {
            $query = "SELECT p.*, 
                      GROUP_CONCAT(ip.ruta_imagen) as imagenes
                      FROM {$this->table} p
                      LEFT JOIN {$this->tableImagenes} ip ON p.id = ip.id_producto
                      WHERE p.id = :id
                      GROUP BY p.id
                      LIMIT 1";
            
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            
            $producto = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($producto) {
                // Convertir imagenes a JSON
                if (!empty($producto['imagenes'])) {
                    $imagenesArray = explode(',', $producto['imagenes']);
                    $producto['imagenes'] = json_encode($imagenesArray);
                } else {
                    $producto['imagenes'] = '[]';
                }
                return $producto;
            }
            
            return false;
        } catch (PDOException $e) {
            error_log("Error en obtenerPorId: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Insertar nuevo producto SIN imágenes (se insertan después)
     */
    public function insertarProducto($nombre, $modelo, $artesano, $categoria, $talla, $color, $precio, $stock, $detalles)
    {
        try {
            $sql = "INSERT INTO {$this->table} 
                    (nombre, modelo, artesano, categoria, talla, color, precio, stock, detalles) 
                    VALUES 
                    (:nombre, :modelo, :artesano, :categoria, :talla, :color, :precio, :stock, :detalles)";
            
            $stmt = $this->conn->prepare($sql);
            
            $stmt->bindParam(':nombre', $nombre, PDO::PARAM_STR);
            $stmt->bindParam(':modelo', $modelo, PDO::PARAM_STR);
            $stmt->bindParam(':artesano', $artesano, PDO::PARAM_STR);
            $stmt->bindParam(':categoria', $categoria, PDO::PARAM_STR);
            $stmt->bindParam(':talla', $talla, PDO::PARAM_STR);
            $stmt->bindParam(':color', $color, PDO::PARAM_STR);
            $stmt->bindParam(':precio', $precio, PDO::PARAM_STR);
            $stmt->bindParam(':stock', $stock, PDO::PARAM_INT);
            $stmt->bindParam(':detalles', $detalles, PDO::PARAM_STR);
            
            if ($stmt->execute()) {
                return $this->conn->lastInsertId();
            }
            
            return false;
        } catch (PDOException $e) {
            error_log("Error en insertarProducto: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Actualizar producto (sin imágenes, se manejan aparte)
     */
    public function actualizar($data)
    {
        try {
            $sql = "UPDATE {$this->table} SET 
                nombre = :nombre, 
                modelo = :modelo, 
                artesano = :artesano, 
                categoria = :categoria, 
                talla = :talla, 
                color = :color, 
                precio = :precio, 
                stock = :stock, 
                detalles = :detalles
                WHERE id = :id";
            
            $stmt = $this->conn->prepare($sql);
            
            $stmt->bindParam(':id', $data['id'], PDO::PARAM_INT);
            $stmt->bindParam(':nombre', $data['nombre'], PDO::PARAM_STR);
            $stmt->bindParam(':modelo', $data['modelo'], PDO::PARAM_STR);
            $stmt->bindParam(':artesano', $data['artesano'], PDO::PARAM_STR);
            $stmt->bindParam(':categoria', $data['categoria'], PDO::PARAM_STR);
            $stmt->bindParam(':talla', $data['talla'], PDO::PARAM_STR);
            $stmt->bindParam(':color', $data['color'], PDO::PARAM_STR);
            $stmt->bindParam(':precio', $data['precio'], PDO::PARAM_STR);
            $stmt->bindParam(':stock', $data['stock'], PDO::PARAM_INT);
            $stmt->bindParam(':detalles', $data['detalles'], PDO::PARAM_STR);
            
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Error en actualizar: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Eliminar producto (las imágenes se eliminan por CASCADE o manualmente)
     */
    public function eliminar($id)
    {
        try {
            // Primero eliminar imágenes relacionadas
            $this->eliminarImagenesProducto($id);
            
            // Luego eliminar el producto
            $sql = "DELETE FROM {$this->table} WHERE id = :id";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Error en eliminar: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Insertar imagen asociada a un producto
     */
    public function insertarImagen($idProducto, $rutaImagen)
    {
        try {
            $sql = "INSERT INTO {$this->tableImagenes} (id_producto, ruta_imagen) 
                    VALUES (:id_producto, :ruta_imagen)";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(":id_producto", $idProducto, PDO::PARAM_INT);
            $stmt->bindParam(":ruta_imagen", $rutaImagen, PDO::PARAM_STR);
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Error en insertarImagen: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Obtener imágenes de un producto
     */
    public function obtenerImagenesProducto($idProducto)
    {
        try {
            $sql = "SELECT ruta_imagen FROM {$this->tableImagenes} 
                    WHERE id_producto = :id_producto";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':id_producto', $idProducto, PDO::PARAM_INT);
            $stmt->execute();
            
            $imagenes = [];
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $imagenes[] = $row['ruta_imagen'];
            }
            
            return $imagenes;
        } catch (PDOException $e) {
            error_log("Error en obtenerImagenesProducto: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Eliminar todas las imágenes de un producto
     */
    public function eliminarImagenesProducto($idProducto)
    {
        try {
            $sql = "DELETE FROM {$this->tableImagenes} WHERE id_producto = :id_producto";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':id_producto', $idProducto, PDO::PARAM_INT);
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Error en eliminarImagenesProducto: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Eliminar una imagen específica por su ruta
     */
    public function eliminarImagenPorRuta($idProducto, $rutaImagen)
    {
        try {
            $sql = "DELETE FROM {$this->tableImagenes} 
                    WHERE id_producto = :id_producto AND ruta_imagen = :ruta_imagen";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':id_producto', $idProducto, PDO::PARAM_INT);
            $stmt->bindParam(':ruta_imagen', $rutaImagen, PDO::PARAM_STR);
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Error en eliminarImagenPorRuta: " . $e->getMessage());
            return false;
        }
    }

    public function obtenerPorCategoria($categoria) {
        try {
            $sql = "SELECT p.*, 
                    GROUP_CONCAT(ip.ruta_imagen) as imagenes
                    FROM {$this->table} p
                    LEFT JOIN {$this->tableImagenes} ip ON p.id = ip.id_producto
                    WHERE p.categoria = :categoria
                    GROUP BY p.id
                    ORDER BY p.id DESC";

            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':categoria', $categoria, PDO::PARAM_STR);
            $stmt->execute();
            $productos = $stmt->fetchAll(PDO::FETCH_ASSOC);

            // Convertir imagenes separadas por coma a JSON y establecer una imagen principal
            foreach ($productos as &$producto) {
                if (!empty($producto['imagenes'])) {
                    $imagenesArray = explode(',', $producto['imagenes']);
                    $producto['imagenes'] = json_encode($imagenesArray);
                    // Primera imagen como imagen principal
                    $producto['imagen'] = $imagenesArray[0] ?? 'sin_imagen.png';
                } else {
                    $producto['imagenes'] = '[]';
                    $producto['imagen'] = 'sin_imagen.png';
                }
            }

            return $productos;
        } catch (PDOException $e) {
            error_log("Error en obtenerPorCategoria: " . $e->getMessage());
            return [];
        }
    }

public function obtenerMasVendidos($limite = 10) {
    /*$sql = "SELECT id, nombre, modelo, artesano, categoria, talla, color, precio, stock, detalles
            FROM producto
            ORDER BY producto DESC
            LIMIT :limite";
    $stmt = $this->conn->prepare($sql);
    $stmt->bindParam(':limite', $limite, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);*/
}

    
}


?>