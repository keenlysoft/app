<?php
namespace models;
/**
 * This file is part of keenly from.
 * @author brain_yang<qiaopi520@qq.com>
 * (c) brain_yang
 * github: https://github.com/keenlysoft/
 * @time 2018年1月27日
 * For the full copyright and license information, please view the LICENSE
 */
defined('DIR') || define('DIR', DIRECTORY_SEPARATOR);

class keenly{
    
    
   private static $rootdir =  __DIR__ . DIR . '..' . DIR; //根目录
   
   
   private static $current_dir = __DIR__ . DIR; //当前目录
   
	   public static function run(){
	       self::writeFile(self::$rootdir . 'keenly.install', 'installed at ' . date('Y-m-d H:i:s'));
	       self::writeFile(self::$rootdir . 'keenly', "<?php require __DIR__ . '/vendor/keenlysoft/keenly/bin/keenly';");
	       @chmod(self::$rootdir . 'keenly', 0755);
	       self::CreateWeb();
	       self::CreateConfig();
	       self::unsetFile('keenly.php');
   }
   
   
   
   private static function unsetFile($file){
	       $path = self::$current_dir.$file;
	       if (is_file($path) && !unlink($path)) {
	           throw new \RuntimeException('Unable to remove installer file: '.$path);
	       }
   }
   
   
	   private static function CreateConfig(){
	       self::copyFile(__DIR__ . '/../vendor/keenlysoft/keenly/config/config.tpl', self::$rootdir.'config/'.'config.php');
	       self::copyFile(__DIR__ . '/../vendor/keenlysoft/keenly/config/database.tpl', self::$rootdir.'config/'.'database.php');
	       self::copyFile(__DIR__ . '/../vendor/keenlysoft/keenly/config/routes.tpl', self::$rootdir.'config/'.'routes.php');
	       self::copyFile(__DIR__ . '/../vendor/keenlysoft/keenly/config/session.tpl', self::$rootdir.'config/'.'session.php');
   }
   
   
   
   private static function CreateWeb(){
       $web = self::$rootdir.'web';
       $conf = self::$rootdir.'config';
	       self::createDirectory($web);
	       self::createDirectory($conf);
	       $data = <<<'PHP'
<?php
/**
 * This file is part of keenly from.
 * @author brain_yang<qiaopi520@qq.com>
 * (c) brain_yang
 * github: https://github.com/keenlysoft/
 * @time 2017年1月27日
 * For the full copyright and license information, please view the LICENSE
 */
// Autoload 自动载入
require __DIR__ . '/../vendor/autoload.php';
// 路由配置
require __DIR__ . '/../config/routes.php';
index;
PHP;

	       self::writeFile($web.'/index.php', $data);

	   }

	   private static function createDirectory($path){
	       if (!is_dir($path) && !mkdir($path, 0755, true) && !is_dir($path)) {
	           throw new \RuntimeException('Unable to create directory: '.$path);
	       }
	   }

	   private static function copyFile($source, $destination){
	       if (!copy($source, $destination)) {
	           throw new \RuntimeException('Unable to copy installer template: '.$source);
	       }
	   }

	   private static function writeFile($path, $contents){
	       if (file_put_contents($path, $contents) === false) {
	           throw new \RuntimeException('Unable to write installer file: '.$path);
	       }
	   }
   
}
