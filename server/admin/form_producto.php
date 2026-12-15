<?php
// Formulario de producto compartido por "nuevo" y "editar".
// Variables que debe definir quien lo incluye:
//   $modo             "nuevo" | "editar"
//   $titulo           titulo de la pagina
//   $accion           URL a la que se envia el formulario
//   $errores          campo => mensaje
//   $old              valores de los campos
//   $imagenesActuales (solo editar) lista de ["id", "archivo"]
//   $marcadasBorrar   (solo editar) ids de imagenes marcadas para borrar
require_once "validar_producto.php";   // lista CATEGORIAS
$modo = $modo ?? "nuevo";
$errores = $errores ?? [];
$old = $old ?? [];
$imagenesActuales = $imagenesActuales ?? [];
$marcadasBorrar = $marcadasBorrar ?? [];
$esEditar = $modo === "editar";

function v($campo) { global $old; return htmlspecialchars((string) ($old[$campo] ?? "")); }
function err($campo) {
    global $errores;
    return isset($errores[$campo]) ? '<div class="error">' . $errores[$campo] . '</div>' : '';
}
function cls($campo) { global $errores; return isset($errores[$campo]) ? ' invalido' : ''; }
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($titulo) ?></title>
  <link rel="icon" type="image/svg+xml" href="logo.svg">
  <link rel="stylesheet" href="admin.css?v=<?= filemtime(__DIR__ . "/admin.css") ?>">
</head>
<body>

  <?php require "menu.php" ?>

  <main class="contenedor">
  <form class="form-producto" id="form-producto" action="<?= htmlspecialchars($accion) ?>" method="POST"
        enctype="multipart/form-data" novalidate data-modo="<?= $modo ?>">
    <h2><?= htmlspecialchars($titulo) ?></h2>

    <?php if ($errores): ?>
      <div class="aviso error">
        <?= isset($errores["general"]) ? $errores["general"] : "Revisa los campos marcados en rojo." ?>
      </div>
    <?php endif; ?>

    <?php if ($esEditar): ?>
      <div class="campo">
        <label>Imágenes actuales</label>
        <?php if ($imagenesActuales): ?>
          <div class="actuales">
            <?php foreach ($imagenesActuales as $i => $img):
              $marcada = in_array((int) $img["id"], $marcadasBorrar, true); ?>
              <figure class="img-actual<?= $marcada ? " marcada" : "" ?>">
                <img src="../imagenes/<?= htmlspecialchars($img["archivo"]) ?>" alt="Imagen <?= $i + 1 ?>">
                <label>
                  <input type="checkbox" name="borrar_imagenes[]" value="<?= (int) $img["id"] ?>"
                         <?= $marcada ? "checked" : "" ?>> Eliminar
                </label>
              </figure>
            <?php endforeach; ?>
          </div>
          <div class="ayuda">Marca las imágenes que quieras quitar. La primera que quede será la portada.</div>
        <?php else: ?>
          <div class="ayuda">Este producto no tiene imágenes.</div>
        <?php endif; ?>
      </div>
    <?php endif; ?>

    <div class="campo<?= cls("imagenes") ?>">
      <label for="imagenes"><?= $esEditar ? "Añadir imágenes" : "Imágenes del producto" ?></label>
      <input type="file" id="imagenes" name="imagenes[]" multiple
             accept="image/jpeg,image/png,image/gif,image/webp,image/bmp,image/avif">
      <div class="ayuda">
        Hasta <?= IMG_MAX_COUNT ?> imágenes en total (JPG, PNG, GIF, WEBP, BMP o AVIF), máx. 5 MB cada una.
        <?= $esEditar ? "Las nuevas se añaden detrás de las actuales." : "La primera será la portada. Si subes varias se mostrarán en carrusel." ?>
        Si no hay ninguna imagen se pondrá una imagen por defecto.
        <?php if ($errores): ?><br><strong>Por seguridad vuelve a seleccionar las imágenes nuevas.</strong><?php endif; ?>
      </div>
      <div class="previas" id="previas"></div>
      <?= err("imagenes") ?>
    </div>

    <div class="campo<?= cls("nombre") ?>">
      <label for="nombre">Nombre</label>
      <input type="text" id="nombre" name="nombre" minlength="3" maxlength="100" required
             value="<?= v("nombre") ?>" placeholder="Ej. Proteína Whey Chocolate">
      <?= err("nombre") ?>
    </div>

    <div class="campo<?= cls("descripcion") ?>">
      <label for="descripcion">Descripción</label>
      <textarea id="descripcion" name="descripcion" rows="3" maxlength="2000"
                placeholder="Detalles del producto..."><?= v("descripcion") ?></textarea>
      <?= err("descripcion") ?>
    </div>

    <div class="campo<?= cls("categoria") ?>">
      <label for="categoria">Categoría</label>
      <select id="categoria" name="categoria" required>
        <option value="">-- Elige una categoría --</option>
        <?php foreach (CATEGORIAS as $cat): ?>
          <option value="<?= $cat ?>" <?= ($old["categoria"] ?? "") === $cat ? "selected" : "" ?>><?= $cat ?></option>
        <?php endforeach; ?>
      </select>
      <?= err("categoria") ?>
    </div>

    <div class="campo<?= cls("marca") ?>">
      <label for="marca">Marca</label>
      <input type="text" id="marca" name="marca" maxlength="50" required
             value="<?= v("marca") ?>" placeholder="Ej. Optimum Nutrition">
      <?= err("marca") ?>
    </div>

    <div class="fila">
      <div class="campo<?= cls("precio") ?>">
        <label for="precio">Precio (€)</label>
        <input type="number" id="precio" name="precio" step="0.01" min="0.01" max="99999999.99" required
               value="<?= v("precio") ?>" placeholder="0.00">
        <?= err("precio") ?>
      </div>

      <div class="campo<?= cls("stock") ?>">
        <label for="stock">Stock</label>
        <input type="number" id="stock" name="stock" step="1" min="0" max="1000000" required
               value="<?= v("stock") ?>" placeholder="0">
        <?= err("stock") ?>
      </div>

      <div class="campo<?= cls("peso") ?>">
        <label for="peso">Peso (kg)</label>
        <input type="number" id="peso" name="peso" step="0.01" min="0.01" max="999999.99" required
               value="<?= v("peso") ?>" placeholder="0.00">
        <?= err("peso") ?>
      </div>
    </div>

    <div class="campo<?= cls("fecha_creacion") ?>">
      <label for="fecha_creacion">Fecha de creación</label>
      <input type="datetime-local" id="fecha_creacion" name="fecha_creacion" step="1"
             value="<?= v("fecha_creacion") ?>">
      <div class="ayuda">Opcional: si se deja vacía se usa la fecha actual.</div>
      <?= err("fecha_creacion") ?>
    </div>

    <div class="botones">
      <?php if ($esEditar): ?>
        <a class="boton secundario" href="gestionar_productos.php" style="flex:1;text-align:center;padding:0.7rem">Cancelar</a>
      <?php endif; ?>
      <button type="submit" class="boton"><?= $esEditar ? "Guardar cambios" : "Guardar producto" ?></button>
    </div>
  </form>
  </main>

  <script>
    // Validacion en el navegador (el servidor vuelve a validar todo)
    const MAX_IMG = <?= IMG_MAX_COUNT ?>, MAX_BYTES = <?= IMG_MAX_BYTES ?>;
    const TIPOS = ["image/jpeg", "image/png", "image/gif", "image/webp", "image/bmp", "image/avif"];
    const form = document.getElementById("form-producto");
    const inputImg = document.getElementById("imagenes");
    const previas = document.getElementById("previas");
    const checksBorrar = [...form.querySelectorAll('input[name="borrar_imagenes[]"]')];

    function mostrarError(input, mensaje) {
      const campo = input.closest(".campo");
      let div = campo.querySelector(".error");
      if (!mensaje) {
        campo.classList.remove("invalido");
        if (div) div.remove();
        return;
      }
      if (!div) {
        div = document.createElement("div");
        div.className = "error";
        campo.appendChild(div);
      }
      campo.classList.add("invalido");
      div.textContent = mensaje;
    }

    function validarImagenes() {
      const nuevas = [...inputImg.files];
      const quedan = checksBorrar.filter(c => !c.checked).length;
      const total = quedan + nuevas.length;
      if (total > MAX_IMG) return "Puede haber como máximo " + MAX_IMG + " imágenes en total (ahora serían " + total + ").";
      for (const f of nuevas) {
        if (!TIPOS.includes(f.type)) return "\"" + f.name + "\" no es un formato de imagen válido.";
        if (f.size > MAX_BYTES) return "\"" + f.name + "\" pesa más de 5 MB.";
      }
      return "";
    }

    function validarCampo(input) {
      if (input === inputImg) return validarImagenes();
      input.value = input.type === "number" || input.type === "datetime-local" ? input.value : input.value.trimStart();
      const v = input.validity;
      if (v.valueMissing) return "Este campo es obligatorio.";
      if (input.required && input.value.trim() === "") return "Este campo es obligatorio.";
      if (v.tooShort) return "Debe tener al menos " + input.minLength + " caracteres.";
      if (v.badInput) return "Introduce un número válido.";
      if (v.rangeUnderflow) return "El valor mínimo es " + input.min + ".";
      if (v.rangeOverflow) return "El valor máximo es " + input.max + ".";
      if (v.stepMismatch) return input.step === "1" ? "Debe ser un número entero." : "Máximo 2 decimales.";
      if (input.id === "fecha_creacion" && input.value && new Date(input.value) > new Date()) {
        return "La fecha no puede ser futura.";
      }
      return "";
    }

    inputImg.addEventListener("change", () => {
      previas.innerHTML = "";
      [...inputImg.files].forEach((f, i) => {
        if (!f.type.startsWith("image/")) return;
        const fig = document.createElement("figure");
        const img = document.createElement("img");
        img.src = URL.createObjectURL(f);
        fig.appendChild(img);
        fig.appendChild(document.createTextNode(form.dataset.modo === "nuevo" && i === 0 ? "Portada" : "Nueva " + (i + 1)));
        previas.appendChild(fig);
      });
      mostrarError(inputImg, validarImagenes());
    });

    checksBorrar.forEach(c => c.addEventListener("change", () => {
      c.closest(".img-actual").classList.toggle("marcada", c.checked);
      mostrarError(inputImg, validarImagenes());
    }));

    form.querySelectorAll("input:not([type=file]):not([type=checkbox]), textarea, select").forEach(input => {
      input.addEventListener("blur", () => mostrarError(input, validarCampo(input)));
    });

    form.addEventListener("submit", e => {
      let primero = null;
      form.querySelectorAll("input:not([type=checkbox]), textarea, select").forEach(input => {
        const msg = validarCampo(input);
        mostrarError(input, msg);
        if (msg && !primero) primero = input;
      });
      if (primero) {
        e.preventDefault();
        primero.focus();
      }
    });
  </script>

</body>
</html>
