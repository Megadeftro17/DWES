<div>

    <?php if ($mostrar_clave): ?>
        <div class="bg-base-200 rounded-xl p-4 mb-6 text-center">
            <h2>Combinación secreta</h2>
            <div class="flex justify-center gap-3 my-4">
                <?php foreach ($clave as $color): ?>
                    <span class="ficha <?=htmlspecialchars($color, ENT_QUOTES, 'UTF-8')?>"
                          title="<?=htmlspecialchars($color, ENT_QUOTES, 'UTF-8')?>"></span>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>

    <!-- TODO
        Mostraré información
        Jugadas
        clave
        otros datos...
     -->
</div>
