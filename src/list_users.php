<?php
    require('../config/database.php');
    $sql = "SELECT 
                id,
                firstname, 
                lastname, 
                mobile_phone, 
                email, 
                photo_url, 
                case
                    when u.status = true then 'Active' else 'Inactive'
                end as status
            FROM users u
            WHERE u.status = true
            ORDER BY firstname ASC";
    $res = pg_query($supa_conn, $sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Combox - List users</title>
    <link rel="icon" type="image/png" href="icons/icono.png">
    <!-- CSS de Bootstrap 4 necesario para el diseño de la tabla -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <!-- SweetAlert2 para el diálogo de confirmación -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
    <div class="container mt-4">
        <h3 class="text-center mb-4">List all users</h3>
        
        <table class="table table-hover">
            <thead class="thead-dark">
                <tr>
                    <th scope="col" class="text-center">Photo</th>
                    <th scope="col">Firstname</th>
                    <th scope="col">Lastname</th>
                    <th scope="col">Mobile Phone</th>
                    <th scope="col">Email</th>
                    <th scope="col">Status</th>
                    <th scope="col" class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = pg_fetch_assoc($res)): ?>
                <tr>
                    <!-- Mostrar foto o texto "Sin foto" -->
                    <td class="text-center align-middle">
                        <?php if (!empty($row['photo_url'])): ?>
                            <img src="<?= htmlspecialchars($row['photo_url']) ?>?v=<?= time() ?>" 
                                 width="50" height="50" 
                                 class="rounded-circle" 
                                 style="object-fit: cover;">
                        <?php else: ?>
                            <span class="text-muted">Sin foto</span>
                        <?php endif; ?>
                    </td>

                    <td class="align-middle"><?= htmlspecialchars($row['firstname']) ?></td>
                    <td class="align-middle"><?= htmlspecialchars($row['lastname']) ?></td>
                    <td class="align-middle"><?= htmlspecialchars($row['mobile_phone']) ?></td>
                    <td class="align-middle"><?= htmlspecialchars($row['email']) ?></td>
                    <td class="align-middle"><?= htmlspecialchars($row['status']) ?></td>
                    
                    <td class="text-center align-middle">
                        <img src="photos/search.png" width="15" alt="Ver" class="mr-2">
                        <a href="edit_user.php?id=<?= $row['id'] ?>" title="Editar usuario" class="mr-2 text-decoration-none">
                            <img src="photos/edit.png" width="15" alt="Editar">
                        </a>
                        <a href="javascript:void(0);" 
                           onclick="confirmarEliminacion(<?= $row['id'] ?>, '<?= htmlspecialchars($row['firstname'], ENT_QUOTES) ?>')" 
                           title="Borrar o Inactivar usuario" 
                           class="mr-2 text-decoration-none">
                            <img src="photos/delete.png" width="15" alt="Borrar">
                        </a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <script>
    function confirmarEliminacion(userId, userName) {
        Swal.fire({
            title: `¿Qué deseas hacer con ${userName}?`,
            text: "Puedes eliminar el usuario permanentemente o inactivarlo.",
            icon: 'warning',
            showDenyButton: true,
            showCancelButton: true,
            confirmButtonText: 'Eliminar',
            denyButtonText: 'Inactivar',
            cancelButtonText: 'Cancelar',
            confirmButtonColor: '#d33',
            denyButtonColor: '#f39c12',
            cancelButtonColor: '#6c757d'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = `delete_user.php?userID=${userId}&action=delete`;
            } else if (result.isDenied) {
                window.location.href = `delete_user.php?userID=${userId}&action=inactivate`;
            }
        });
    }
    </script>
</body>
</html>