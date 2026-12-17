<?php

class PeselInfoPlugin extends LMSPlugin
{
    const PLUGIN_DIRECTORY_NAME = 'PeselInfoPlugin';
    const PLUGIN_NAME = 'Sprawdzanie Pesel - logi';
    const PLUGIN_ALIAS = 'pesel_info_plugin';
    const PLUGIN_DESCRIPTION = 'Plugin do wyswietlania logów sprawdzania zastrzeżonych numerów pesel';
    const PLUGIN_AUTHOR = 'Mateusz Irzyk tech@strzyzowski.net';

    public function registerHandlers()
    {
        $this->handlers = [
            'smarty_initialized' => [
                'class' => 'PeselInfoInitHandler',
                'method' => 'smartyInit',
            ],
            'customerinfo_before_display' => array(
                'class' => 'PeselInfoInitHandler',
                'method' => 'customerInfo'
            ),
            'menu_initialized' => [
                'class' => 'PeselInfoInitHandler',
                'method' => 'menuInit',
            ],
            'modules_dir_initialized' => array(
                'class' => 'PeselInfoInitHandler',
                'method' => 'modulesDirInit',
            ),
        ];
    }
}
