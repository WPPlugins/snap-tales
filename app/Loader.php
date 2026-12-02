<?php

declare(strict_types=1);

namespace BeycanPress\SnapTales;

use BeycanPress\SnapTales\PluginHero\Helpers;

class Loader extends PluginHero\Plugin
{
    /**
     * @param string $pluginFile
     */
    public function __construct(string $pluginFile)
    {
        parent::__construct([
            'pluginFile' => $pluginFile,
            'textDomain' => 'snap-tales',
            'pluginKey' => 'snap-tales',
            'settingKey' => 'snap-tales-settings'
        ]);

        Helpers::feedback(true, 'snap-tales');

        add_action('plugins_loaded', function (): void {
            new Integrations\Register();
        });

        new Shortcode\Manager();

        add_filter(
            'plugin_action_links_' . plugin_basename(Helpers::getProp('pluginFile')),
            [$this, 'pluginActionLinks']
        );
    }

    /**
     * @param array<string,string> $links
     * @return array<string,string>
     */
    public function pluginActionLinks(array $links): array
    {
        // @phpcs:disable
        $links[] = '<a href="https://beycanpress.com/snap-tales/?utm_source=free_version&utm_medium=plugins_list" style="color: #389e38;font-weight: bold;" target="_blank">' . __('Buy Premium', 'snap-tales') . '</a>';
        $links[] = '<a href="' . admin_url('admin.php?page=snap-tales-settings') . '">' . __('Settings', 'snap-tales') . '</a>';
        $links[] = '<a href="https://beycanpress.gitbook.io/snap-tales-docs/" target="_blank">' . __('Documentation', 'snap-tales') . '</a>';
        // @phpcs:enable

        return $links;
    }

    /**
     * @return void
     */
    public function adminProcess(): void
    {
        add_action('init', function (): void {
            new Pages\AdminStory();
            new Pages\AdminStoryBox();

            if (file_exists(Helpers::getLogFilePath())) {
                new Pages\DebugLogs();
            }
            new Settings();
        }, 9);
    }

    /**
     * @return void
     */
    public static function uninstall(): void
    {
        if (Settings::get('dds')) {
            delete_option(Helpers::getProp('settingKey'));
        }

        // the debug log used to go with the plugin folder, whatever the setting says
        self::deleteLogDir(Helpers::getProp('pluginKey') . '_log_dir');
    }

    /**
     * Removes the uploads folder of the debug log. The folder name comes from an
     * option, so only a name the plugin itself creates is accepted.
     * @param string $option
     * @return void
     */
    private static function deleteLogDir(string $option): void
    {
        global $wp_filesystem;

        $name = (string) get_option($option);
        delete_option($option);

        if (!preg_match('/^snap-tales-logs-[A-Za-z0-9-]+$/', $name)) {
            return;
        }

        $dir = trailingslashit(wp_upload_dir(null, false)['basedir']) . $name;

        if (is_dir($dir) && WP_Filesystem()) {
            $wp_filesystem->rmdir($dir, true);
        }
    }
}
