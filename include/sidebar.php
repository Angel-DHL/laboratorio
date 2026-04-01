<?php
// Es una buena práctica iniciar el código PHP en la parte superior.
include '../include/log-data.php';

/**
 * Crea el HTML para un ítem de menú simple (un enlace) de forma segura.
 * @param string $href La URL del enlace.
 * @param string $icon La clase del ícono (ej. 'fa-solid fa-house').
 * @param string $text El texto visible del enlace.
 * @return string El HTML del <li>.
 */
function menuItem($href, $icon, $text) {
    // Usamos htmlspecialchars() para prevenir vulnerabilidades XSS.
    // Esto convierte caracteres especiales como < > & " ' en entidades HTML.
    $href = htmlspecialchars($href, ENT_QUOTES, 'UTF-8');
    $icon = htmlspecialchars($icon, ENT_QUOTES, 'UTF-8');
    $text = htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
    
    return "<li class='nav-item'><a class='nav-link' href='{$href}'><i class='{$icon}'></i>{$text}</a></li>";
}

/**
 * Crea el HTML para un submenú desplegable (dropdown) de forma segura.
 * ESTA FUNCIÓN ES RECURSIVA: puede crear dropdowns dentro de otros.
 * @param string $id El ID único para el elemento colapsable.
 * @param string $icon La clase del ícono para el título del dropdown.
 * @param string $title El texto visible del título.
 * @param array $items Un arreglo de ítems de menú (pueden ser enlaces o otros dropdowns).
 * @return string El HTML del <li> con el submenú.
 */
function menuDropdown($id, $icon, $title, $items) {
    // Aplicamos seguridad a las variables del dropdown principal.
    $id_safe = htmlspecialchars($id, ENT_QUOTES, 'UTF-8');
    $icon_safe = htmlspecialchars($icon, ENT_QUOTES, 'UTF-8');
    $title_safe = htmlspecialchars($title, ENT_QUOTES, 'UTF-8');
    
    $html = "
    <li class='nav-item'>
        <a class='nav-link' href='#' data-toggle='collapse' aria-expanded='false' data-target='#{$id_safe}' aria-controls='{$id_safe}'>
            <i class='{$icon_safe}'></i>{$title_safe}
        </a>
        <div id='{$id_safe}' class='collapse submenu'>
            <ul class='nav flex-column'>";
    
    // Itera sobre cada ítem para decidir si es un enlace o un submenú
    foreach ($items as $item) {
        // Si el ítem tiene una clave 'sub_items', es un submenú anidado.
        if (isset($item['sub_items'])) {
            // La función se llama a sí misma para construir el submenú anidado.
            $html .= menuDropdown($item['id'], $item['icon'], $item['text'], $item['sub_items']);
        } else {
            // De lo contrario, es un enlace simple.
            $html .= menuItem($item['href'], $item['icon'], $item['text']);
        }
    }
    
    $html .= "</ul>
        </div>
    </li>";

    return $html;
}
?>

<nav class="navbar navbar-expand-lg navbar-light">
  <a class="d-xl-none d-lg-none" href="#">Inicio</a>
  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav"
    aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
  </button>

  <div class="collapse navbar-collapse" id="navbarNav">
    <ul class="navbar-nav flex-column">

      <li class="nav-divider">Menu</li>
      <?php echo menuItem("../pages/", "fa-solid fa-house", "Inicio"); ?>

      <?php if ($Administrator == '1'): ?>
      <li class="nav-divider"><i class="fa-solid fa-user-pen"></i> Administración</li>
      <?php
                    echo menuDropdown("submenu-111", "fa-solid fa-gear", "ADM", [
                        ["href" => "sec-users.php", "icon" => "fa-solid fa-user-gear", "text" => "Usuarios"],
                        ["href" => "mt-materials.php", "icon" => "fa-solid fa-dna", "text" => "Materiales"],
                        ["href" => "adm-mails.php", "icon" => "fa-solid fa-share-from-square", "text" => "Correos"]
                    ]);
                ?>
      <?php endif; ?>

      <?php if ($Analisis == '1'): ?>
      <li class="nav-divider"><i class="fa-solid fa-dna"></i> Procesos</li>
      <?php
                    // --- Menú de Análisis de Datos ---
                    echo menuDropdown("submenu-8", "fa-solid fa-chart-simple", "Resultados", [
                        ["href" => "../pages/rp-dashboard.php", "icon" => "fa-solid fa-chart-line", "text" => "Dashboard"],
                        ["href" => "../pages/rp-analisis-lab.php", "icon" => "fa-solid fa-vial-circle-check", "text" => "Reporte de análisis"]
                    ]);
                    
                    // --- Menú de Análisis Específicos ---
                    echo menuDropdown("submenu-999", "fa-brands fa-gripfire", "Análisis especificos", [
                        ["href" => "../pages/apc-control.php", "icon" => "fa-brands fa-yelp", "text" => "Fusión"],
                        ["href" => "../pages/apc-control-ha.php", "icon" => "fa-brands fa-yelp", "text" => "Afino"],
                        ["href" => "../pages/apc-control-mcc.php", "icon" => "fa-brands fa-yelp", "text" => "Colada"],
                        ["href" => "../pages/cal-control-silo.php", "icon" => "fa-brands fa-yelp", "text" => "Silos"],
                    ]);
                ?>
      <?php endif; ?>

      <?php if ($Eads == '1'): ?>
      <?php
                    // El menú EOD ahora es un desplegable principal.
                    // Se eliminó el `if` redundante que estaba aquí.
                    echo menuDropdown('submenu-eod', 'fa-regular fa-star-half-stroke', 'EOD', [
                        ["href" => "../pages/eod-tableros-view.php", "icon" => "fa-solid fa-border-none", "text" => "Tableros"],
                        ["href" => "../pages/eod-administrator.php", "icon" => "fa-regular fa-rectangle-list", "text" => "Formulario"],
                        ["href" => "../pages/eod-catalogos.php", "icon" => "fa-solid fa-thumbtack", "text" => "Catalogos"]
                    ]);
                ?>
      <?php endif; ?>

      <?php if ($Metrologia == '1'): ?>
      <?php
                    echo menuItem("../pages/mto-calibraciones.php", "fa-solid fa-compass-drafting", "Verificaciones");
                ?>
      <?php endif; ?>

      <?php if ($Evidencias == '1'): ?>
      <?php
                    echo menuItem("../pages/chk-evidencias.php", "fa-solid fa-file-image", "Evidencias");
                ?>
      <?php endif; ?>

      <li class="nav-divider"><i class="fa-solid fa-clock-rotate-left"></i> Consultas</li>
      <?php if ($Chatarra == '1'): ?>
      <?php
                    // El menú EOD ahora es un desplegable principal.
                    // Se eliminó el `if` redundante que estaba aquí.
                    echo menuDropdown('submenu-esc', 'fa-brands fa-gripfire', 'Analísis especificos', [
                        ["href" => "../pages/con-apc-control.php", "icon" => "fa-solid fa-inbox", "text" => "Fusión"],
                        ["href" => "../pages/con-apc-control-ha.php", "icon" => "fa-solid fa-inbox", "text" => "Afino"],
                        ["href" => "../pages/con-apc-control-mcc.php", "icon" => "fa-solid fa-inbox", "text" => "Colada"],
                        ["href" => "../pages/con-cal-control-silo.php", "icon" => "fa-solid fa-inbox", "text" => "Silos"],
                    ]);
                ?>
      <?php endif; ?>
      <?php
                // --- Menú de Consultas (con lógica de roles) ---
                $consultasItems = [];

                if ($Administrator == '1') {
                    // Vista para Administrador: Un submenú anidado "ALL ACCESS"
                    $consultasItems[] = [
                        'id' => 'submenu-consultas-admin',
                        'icon' => 'fa-solid fa-user-shield',
                        'text' => 'ALL ACCESS',
                        'sub_items' => [
                            ["href" => "con-insumos.php", "icon" => "fa-solid fa-database", "text" => "Insumos"],
                            ["href" => "con-polvos.php", "icon" => "fa-solid fa-database", "text" => "Polvos Zinc"],
                            ["href" => "con-ch.php", "icon" => "fa-solid fa-database", "text" => "Residuales"],
                            ["href" => "con-cq.php", "icon" => "fa-solid fa-database", "text" => "CQ"],
                        ]
                    ];
                } else {
                    // Vista para Usuarios Regulares: Lista simple con sus permisos
                    if ($Insumos == '1') { $consultasItems[] = ["href" => "con-insumos.php", "icon" => "fa-solid fa-flask", "text" => "Insumos"]; }
                    if ($PolvoZn == '1') { $consultasItems[] = ["href" => "con-polvos.php", "icon" => "fa-solid fa-flask", "text" => "Polvos Zinc"]; }
                    if ($Chatarra == '1') { $consultasItems[] = ["href" => "con-ch.php", "icon" => "fa-solid fa-flask", "text" => "Residuales"]; }
                    if ($CqElementos == '1') { $consultasItems[] = ["href" => "con-cq.php", "icon" => "fa-solid fa-flask", "text" => "CQ"]; }
                }

                // Solo se muestra el menú "Consultas" si el usuario tiene acceso a algo
                if (!empty($consultasItems)) {
                    echo menuDropdown("submenu-consultas", "fa-solid fa-users-viewfinder", "Consultas", $consultasItems);
                }
            ?>
    </ul>
  </div>
</nav>