<div>
    <div>
        <h2>Información</h2>

        <?php if (isset($html_porcentajes)): ?>
            <div class="bg-base-200 rounded-xl p-4 mb-6 text-center">
                <?= $html_porcentajes ?>
            </div>
        <?php endif; ?>

        <?php if (isset($html_clave)): ?>
            <div class="bg-base-200 rounded-xl p-4 mb-6 text-center">
                <h2>Combinación secreta</h2>
                <div class='flex justify-center gap-3 my-4'>
                    <?= $html_clave ?>
                </div>
            </div>
        <?php endif; ?>

        <?php if (isset($html_jugada_actual)): ?>
            <?= $html_jugada_actual ?>
        <?php endif; ?>

        <?php if (!empty($html_historico)): ?>
            <?= $html_historico ?>
        <?php else: ?>
            <div class="text-center py-12 text-base-content/50">
                <p class="text-lg font-medium">Todavía no hay jugadas</p>
                <p class="text-sm mt-2">
                    Selecciona cuatro colores y realiza tu primer intento.
                </p>
            </div>
        <?php endif; ?>
    </div>
</div>