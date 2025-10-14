<?php
include("../Config/LoginBD.php");



$sql = "SELECT * FROM productos ORDER BY categoria"; // Ordenar los productos por categoría
$resultado = mysqli_query($conn, $sql);

$prevCategoria = null;

// Función para obtener el stock disponible de un producto específico
function obtenerStockDisponible($producto_id)
{
    global $conn;
    $query = "SELECT stock_disponible FROM productos WHERE id_producto = '$producto_id'";
    $resultado = mysqli_query($conn, $query);

    if ($resultado && mysqli_num_rows($resultado) > 0) {
        $fila = mysqli_fetch_assoc($resultado);
        return $fila['stock_disponible'];
    }

    return 0;
}

// Función para actualizar el stock disponible de un producto específico
function actualizarStockDisponible($producto_id, $nuevo_stock)
{
    global $conn;
    $query = "UPDATE productos SET stock_disponible = '$nuevo_stock' WHERE id_producto = '$producto_id'";
    mysqli_query($conn, $query);
}

?>



<?php

while ($producto = mysqli_fetch_assoc($resultado)) {
    $stock_disponible = $producto['stock_disponible'];
    $categoria_actual = $producto['categoria'];

    if ($categoria_actual !== $prevCategoria) {
        // Mostrar la categoría solo cuando cambia
        $prevCategoria = $categoria_actual;
?>
        <div class="category-container">
            <h2 class="title"><?php echo $categoria_actual; ?></h2>
            <hr>
        </div>
    <?php
    }
    ?>
    <div class="product-container">
        <div class="container">
            <img class="product-image" src="../imagen/<?php echo $producto['imagen']; ?>" alt="<?php echo $producto['nombre_producto']; ?>">
            <div class="product-details">
                <div class="product-name"><?php echo $producto['nombre_producto']; ?></div>
                <div class="product-des"><?php echo $producto['descripcion']; ?></div>
                <div class="product-price">$<?php echo $producto['precio']; ?></div>
                <div class="product-stock">Stock Disponible: <?php echo $stock_disponible; ?></div>
                <div class="quantity-selector">
                    <label class="quantity-label">Cantidad:</label>
                    <input class="quantity-input" type="number" min="1" max="<?php echo $stock_disponible; ?>" value="1">
                    <button class="increment-button" onclick="incrementQuantity(this)">+</button>
                </div>
                <button class="add-to-cart-button" onclick="addToCart('<?php echo $producto['nombre_producto']; ?>', <?php echo $producto['precio']; ?>, <?php echo $stock_disponible; ?>)">Añadir al carrito</button>
            </div>
        </div>
    </div>

    <div id="stock-message" class="stock-message">
        <span class="close-btn" onclick="closeMessage()">&times;</span>
        <p id="stock-message-content"></p>
    </div>

<?php
}

?>

</div>

<script>
    function showStockMessage(message) {
        const stockMessage = document.getElementById('stock-message');
        const stockMessageContent = document.getElementById('stock-message-content');
        stockMessageContent.textContent = message;
        stockMessage.style.display = 'block';
    }

    function closeMessage() {
        const stockMessage = document.getElementById('stock-message');
        stockMessage.style.display = 'none';
    }
</script>


<style>
    /* Estilos de ejemplo para el contenedor del carrito */
    #carrito-container {
        position: fixed;
        top: 100px;
        right: 20px;
        width: 250px;
        background-color: #f2f2f2;
        border: 1px solid #ccc;
        padding: 10px;
        text-align: center;
        border-radius: 20px;
    }

    /* Estilos de ejemplo para el icono de carrito */
    #carrito-icon {
        cursor: pointer;
        font-size: 24px;
        margin-bottom: 5px;
        display: inline-block;
        margin: 0 auto;
    }

    /* Estilos de ejemplo para el contenido del carrito */
    #carrito-content {
        display: none;
        margin-top: 10px;
        text-align: left;
        margin-bottom: 10px;


    }

    /* Estilos de ejemplo para cada ítem del carrito */
    .carrito-item {
        padding: 5px;
        font-size: 14px;
        display: flex;
        flex-direction: column;
        margin-bottom: 10px;
    }

    /* Estilos de ejemplo para ítems agregados al carrito */
    .carrito-item-added {
        background-color: #d3f2c4;
        border-radius: 10px;
    }

    strong {
        text-transform: uppercase;
    }

    #btn-comprar {
        background-color: #b74add;
        color: white;
        padding: 10px;
        border: none;
        border-radius: 10px;
        cursor: pointer;
        display: none;
        text-align: center;
        margin: 0 auto;
    }

    /*////////////////////// */
    /*///MENSAJE ALERT STOCK */
    /*///////////////////// */

    .stock-message {
        display: none;
        position: fixed;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        background-color: #f0f0f0;
        border: 1px solid #ccc;
        border-radius: 10px;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        padding: 30px 50px;
        z-index: 9999;
        max-width: 380px;
        text-align: center;
    }

    .stock-message p {
        margin: 0;
        color: #333;
        font-size: 16px;
        line-height: 1.5;
    }

    .close-btn {
        color: #48216c;
        font-size: 26px;
        font-weight: bold;
        cursor: pointer;
        position: absolute;
        top: 8px;
        right: 16px;
    }

    .close-btn:hover {
        color: #683697;
    }

    /* Agrega transiciones para un efecto suave */
    .stock-message {
        animation: fadeIn 0.3s ease-in-out;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
        }

        to {
            opacity: 1;
        }
    }
</style>