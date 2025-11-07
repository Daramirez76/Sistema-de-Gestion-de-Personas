<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./css/styles.css">
    <title>Main</title>
</head>
<body>
    <header>
        <h1>Sistema de Gestion de Personas</h1>
        <p>Registra tus datos y explora las diferentes acciones</p>
    </header>
    <main>
        <form action="persona.php" method="post" id="formulario">
            <div>
                <label for="nombre">Nombre: </label>
                <input type="text" name="nombre" id="nombre">
                <br>
            </div>
            <div>
                <label for="apellido">Apellido: </label>
                <input type="text" name="apellido" id="apellido">
                <br>
            </div>
            <div>
                <label for="fecha">Fecha de nacimiento: </label>
                <input type="date" name="fecha" id="fecha">
                <br>
            </div>
            <div>
                <label for="email">Email: </label>
                <input type="email" name="email" id="email">
                <br>
            </div>
            <div>
                <label for="telefono">telefono: </label>
                <input type="text" name="telefono" id="telefono">
                <br>
            </div>
            <div>
                <label for="genero">Genero: </label>
                <select name="genero" id="genero">
                    <option value="masculino">Masculino</option>
                    <option value="femenino">Femenino</option>
                    <option value="otro">Otro</option>
                </select>
                <br>
            </div>
            <div>
                <input type="submit" value="Crear Persona">
            </div>
        </form>
    </main>
    <footer>
        <p>Trabajo realizado por David Alexander Ramirez Barrios <?php echo date('Y');?></p>
    </footer>
</body>
</html>
