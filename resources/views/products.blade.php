<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Productos</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            margin: 0;
            padding: 20px;
        }
        h1 {
            text-align: center;
        }
        form {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
            justify-content: center;
        }
        input, button {
            padding: 10px;
            font-size: 14px;
        }
        button {
            cursor: pointer;
            background: #007BFF;
            color: white;
            border: none;
            border-radius: 4px;
        }
        button:hover {
            background: #c7e2ff;
        }
        table {
            width: 80%;
            margin: auto;
            border-collapse: collapse;
            background: white;
            box-shadow: 0 0 5px rgba(0,0,0,0.1);
        }
        th, td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
            text-align: center;
        }
        th {
            background: #007BFF;
            color: white;
        }
        .action-btn {
            background: none;
            border: none;
            cursor: pointer;
            font-size: 14px;
            margin: 0 5px;
        }
        .delete {
            color: red;
        }
        .edit {
            color: green;
        }

        /* Estilos del modal */
        .modal {
            display: none; 
            position: fixed;
            z-index: 1000;
            left: 0; top: 0;
            width: 100%; height: 100%;
            background: rgba(0,0,0,0.5);
            justify-content: center; 
            align-items: center;
        }
        .modal-content {
            background: white;
            padding: 20px;
            border-radius: 6px;
            width: 300px;
            text-align: center;
            box-shadow: 0 0 10px rgba(0,0,0,0.2);
        }
        .modal-content h2 {
            margin-bottom: 15px;
        }
        .modal-content input {
            width: 90%;
            margin-bottom: 10px;
        }
        .close-btn {
            background: #aaa;
        }
        .close-btn:hover {
            background: #888;
        }
    </style>
</head>
<body>
    <h1>Gestión de Productos</h1>

    <form id="productForm">
        <input type="text" id="name" placeholder="Nombre" required>
        <input type="number" step="0.01" id="price" placeholder="Precio" required>
        <button type="submit">Agregar</button>
    </form>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Precio</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody id="productTableBody"></tbody>
    </table>

    <!-- Modal para editar -->
    <div id="editModal" class="modal">
        <div class="modal-content">
            <h2>Editar Producto</h2>
            <form id="editForm">
                <input type="hidden" id="editId">
                <input type="text" id="editName" placeholder="Nombre" required>
                <input type="number" step="0.01" id="editPrice" placeholder="Precio" required>
                <div style="margin-top: 10px;">
                    <button type="submit">Guardar</button>
                    <button type="button" class="close-btn" onclick="closeModal()">Cancelar</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const apiUrl = '/api/products';
        const apiToken = "secreto123"; // 👈 token fijo por ahora
    
        async function loadProducts() {
            const res = await fetch(apiUrl, {
                headers: {
                    "Authorization": `Bearer ${apiToken}`,
                    "Accept": "application/json"
                }
            });
            const products = await res.json();
            const tbody = document.getElementById('productTableBody');
            tbody.innerHTML = '';
            products.forEach(p => {
                tbody.innerHTML += `
                    <tr>
                        <td>${p.id}</td>
                        <td>${p.name}</td>
                        <td>$${p.price}</td>
                        <td>
                            <button class="action-btn edit" onclick="openModal(${p.id}, '${p.name}', ${p.price})">✏️ Editar</button>
                            <button class="action-btn delete" onclick="deleteProduct(${p.id})">🗑️ Eliminar</button>
                        </td>
                    </tr>`;
            });
        }
    
        document.getElementById('productForm').addEventListener('submit', async e => {
            e.preventDefault();
            const name = document.getElementById('name').value;
            const price = document.getElementById('price').value;
    
            await fetch(apiUrl, {
                method: 'POST',
                headers: { 
                    'Content-Type': 'application/json',
                    "Authorization": `Bearer ${apiToken}`
                },
                body: JSON.stringify({ name, price })
            });
    
            e.target.reset();
            loadProducts();
        });
    
        async function deleteProduct(id) {
            await fetch(`${apiUrl}/${id}`, { 
                method: 'DELETE',
                headers: {
                    "Authorization": `Bearer ${apiToken}`
                }
            });
            loadProducts();
        }
    
        function openModal(id, name, price) {
            document.getElementById('editId').value = id;
            document.getElementById('editName').value = name;
            document.getElementById('editPrice').value = price;
            document.getElementById('editModal').style.display = 'flex';
        }
    
        function closeModal() {
            document.getElementById('editModal').style.display = 'none';
        }
    
        document.getElementById('editForm').addEventListener('submit', async e => {
            e.preventDefault();
            const id = document.getElementById('editId').value;
            const name = document.getElementById('editName').value;
            const price = document.getElementById('editPrice').value;
    
            await fetch(`${apiUrl}/${id}`, {
                method: 'PUT',
                headers: { 
                    'Content-Type': 'application/json',
                    "Authorization": `Bearer ${apiToken}`
                },
                body: JSON.stringify({ name, price })
            });
    
            closeModal();
            loadProducts();
        });
    
        loadProducts();
    </script>
    
</body>
</html>
