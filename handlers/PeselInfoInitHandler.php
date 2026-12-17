<?php

use Blase\PeselInfoPlugin\PeselLog;

class PeselInfoInitHandler
{
    public function smartyInit(Smarty $hook_data)
    {
        $template_dirs = $hook_data->getTemplateDir();
        $plugin_templates = PLUGINS_DIR . DIRECTORY_SEPARATOR . PeselInfoPlugin::PLUGIN_DIRECTORY_NAME . DIRECTORY_SEPARATOR . 'templates';
        array_unshift($template_dirs, $plugin_templates);
        $hook_data->setTemplateDir($template_dirs);

        return $hook_data;
    }

	public function menuInit(array $hook_data = array()) {
        $prepend = '<span style="color: black; font-weight: bold;">[PESEL]</span>';

		$hook_data['log']['submenu'] = array_merge($hook_data['log']['submenu'], 
            array( 
                'esad_package_list' => array(
                    'name' => $prepend . ' Wszystkie logi',
                    'link' => '?m=pesel_info_list',
                    'tip' => 'Lista wszystkich logów weryfikacji PESEL',
                ),
        ));

		return $hook_data;
	}

    public function modulesDirInit(array $hook_data = array())
    {
        $plugin_modules = PLUGINS_DIR . DIRECTORY_SEPARATOR . PeselInfoPlugin::PLUGIN_DIRECTORY_NAME . DIRECTORY_SEPARATOR . 'modules';
        array_unshift($hook_data, $plugin_modules);
        return $hook_data;
    }

    public function customerInfo(array $hook_data)
    {
        global $SMARTY;

        $cID = intval($hook_data['customerinfo']['id']);

        $args = [
            'module' => 'customerssncheck',
            'key' => 'customerid',
            'value' => $cID
        ];
        $sysLog = SYSLOG::getInstance();
        $logs = $sysLog->GetTransactions($args) ?? [];

        foreach ($logs as &$log) {
            $sysLog->DecodeTransaction($log);
        }

        $logs = array_map(fn (array $data) => PeselLog::fromTransactionLog($data), $logs);

        $SMARTY->assign('peselInfoLogs', $logs);

        return $hook_data;
    }
}
