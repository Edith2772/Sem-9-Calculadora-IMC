<!DOCTYPE html>
<!--
Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
Click nbfs://nbhost/SystemFileSystem/Templates/Project/PHP/PHPProject.php to edit this template
-->
<!DOCTYPE html>
<?php
if (isset($_POST["peso"]) && isset($_POST["estatura"])) {
    $nombre = $_POST["nombre"];
    $peso = $_POST["peso"];
    $estatura = str_replace(",", ".", $_POST["estatura"]);

    if ($peso > 0 && $estatura > 0) {
        $imc = $peso / ($estatura * $estatura);
        $imc = round($imc, 2);

        if ($imc < 18.5) {
            $resultado = "Peso bajo";
        } elseif ($imc < 25) {
            $resultado = "Peso normal";
        } elseif ($imc < 30) {
            $resultado = "Sobrepeso";
        } else {
            $resultado = "Obesidad";
        }
    } else {
        $error = "Datos incorrectos";
    }
}
?>
<html>
    <head>
        <meta charset="UTF-8">
        <title>Sem9</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <style>
            .btn-orange {
                background-color: #ff7a00;
                color: white;
            }
            .btn-orange:hover {
                background-color: #e66b00;
                color: white;
            }
        </style>
    </head>
    <body class="bg-light">
        <div class="d-flex justify-content-center align-items-center vh-100">
            <div class="card p-4 shadow" style="width: 400px;">
                <h3 class="text-center mb-3">Calculadora de IMC</h3>
                <form method="POST" id="formIMC">
                    <div class="mb-3">
                        <label>Nombre</label>
                        <input type="text" name="nombre" class="form-control" required value="<?php echo isset($nombre) ? $nombre : ''; ?>">
                    </div>
                    <div class="mb-3">
                        <label>Peso (kilogramos)</label>
                        <input type="number" name="peso" class="form-control" min="1" required value="<?php echo isset($peso) ? $peso : ''; ?>">
                    </div>
                    <div class="mb-3">
                        <label>Estatura (metros)</label>
                        <input type="number" step="0.01" name="estatura" class="form-control" placeholder="Ej: 1.65" required value="<?php echo isset($estatura) ? $estatura : ''; ?>">
                    </div>
                    <button type="submit" class="btn btn-orange w-100">Calcular</button>
                    <button type="button" class="btn btn-orange w-100 mt-2" onclick="Borrarcampo()">Borrar</button>
                </form>

                <button class="btn btn-orange w-100 mt-3" data-bs-toggle="modal" data-bs-target="#modalEditar">
                    Editar datos
                </button>

                <?php
                if (isset($imc)) {
                    echo "<div class='alert mt-3' style='background-color:#ffe0cc;'>";
                    echo "<strong>Nombre:</strong> $nombre <br>";
                    echo "<strong>IMC:</strong> $imc <br>";
                    echo "<strong>Resultado:</strong> $resultado";
                    echo "</div>";
                }
                if (isset($error)) {
                    echo "<div class='alert alert-danger mt-3'>$error</div>";
                }
                ?>
            </div>
        </div>

        <div class="modal fade" id="modalEditar" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header" style="background-color:#ff7a00; color:white;">
                        <h5 class="modal-title">Editar los datos</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <label>Nombre</label>
                        <input type="text" id="Editarnombre" class="form-control"><br>
                        <label>Peso</label>
                        <input type="number" id="Editarpeso" class="form-control"><br>
                        <label>Estatura</label>
                        <input type="number" step="0.01" id="Editarestatura" class="form-control">
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-orange" onclick="Guardarcambios()">Guardar</button>
                        <button class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    </div>
                </div>
            </div>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
        <script>
                            document.getElementById("modalEditar").addEventListener("show.bs.modal", function () {
                                document.getElementById("Editarnombre").value = document.getElementsByName("nombre")[0].value;
                                document.getElementById("Editarpeso").value = document.getElementsByName("peso")[0].value;
                                document.getElementById("Editarestatura").value = document.getElementsByName("estatura")[0].value;
                            });

                            function Guardarcambios() {
                                document.getElementsByName("nombre")[0].value = document.getElementById("Editarnombre").value;
                                document.getElementsByName("peso")[0].value = document.getElementById("Editarpeso").value;
                                document.getElementsByName("estatura")[0].value = document.getElementById("Editarestatura").value;
                                document.getElementById("formIMC").submit();
                            }

                            function Borrarcampo() {
                                window.location.href = window.location.pathname;
                            }
        </script>
    </body>
</html>