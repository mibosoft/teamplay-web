<?php render($GLOBALS['layout'] == 2 ? '_headernomenu' : '_headercup', array('title' => $baseInfo->bas->namn, 'settings' => $settings, 'menuItems' => $menuItems)) ?>

<div class="container">
    <div class="content">
        <h2 class="text-2xl font-bold text-slate-800"><?php echo S_INTRESSEANMALANDOMARE ?></h2>
        <p><?php echo $baseInfo->bas->anmalan_d ?></p>
        <br>
        <p><?php echo S_SISTAANMALNINGSDAG ?> : <strong><?php echo $baseInfo->bas->sista_anmd ?></strong></p>
        <br>
        <p><a class="btn btn-info" href="<?php echo $settings[0]->bool11 == 'true' ? 'https://www.domarappen.se/?teamplay_ref=' . $_GET['home'] : $settings[0]->string21 . '/' . $settings[0]->value21 . '/?intresseanmalan!&sprak=' . $GLOBALS['lang']  . '&' ?>" role="button" target="_blank"><?php echo S_ANMALNINGSFORMULAR ?></a></p>
    </div><!-- /.content -->
</div>

<?php render('_footercup', array('baseInfo' => $baseInfo, 'settings' => $settings)) ?>